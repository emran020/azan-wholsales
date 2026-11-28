<?php

declare(strict_types=1);

namespace Tests\Feature\WholesalerRouting;

use App\Data\WholesalerRouting\WholesalerCatalogItemData;
use App\Models\Reseller;
use App\Models\WholesalerRouting\ApiLog;
use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\OrderRouting;
use App\Models\WholesalerRouting\ProductDedupReview;
use App\Models\WholesalerRouting\RoutedOrder;
use App\Models\WholesalerRouting\StockMovement;
use App\Models\WholesalerRouting\Wholesaler;
use App\Models\WholesalerRouting\WholesalerProduct;
use App\Services\WholesalerRouting\ProductDeduplicationService;
use App\Services\WholesalerRouting\ResellerPricingService;
use App\Services\WholesalerRouting\SmartOrderRoutingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MultiWholesalerRoutingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Config::set('database.default', 'sqlite_routing_test');
        Config::set('database.connections.sqlite_routing_test', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => false,
        ]);
        Config::set('database.connections.sqlite_logs_test', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        Config::set('wholesaler-routing.api_logs.connection', 'sqlite_logs_test');
        Config::set('queue.default', 'sync');

        DB::purge('sqlite_routing_test');
        DB::purge('sqlite_logs_test');

        Schema::connection('sqlite_routing_test')->create('resellers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->string('api_key', 64)->nullable()->unique();
            $table->string('api_secret_hash', 255)->nullable();
            $table->string('margin_type', 20)->default('PERCENTAGE');
            $table->decimal('margin_value', 10, 2)->default(10.00);
            $table->string('webhook_url', 255)->nullable();
            $table->text('webhook_secret')->nullable();
            $table->boolean('split_allowed')->default(false);
            $table->decimal('max_slippage_percent', 5, 2)->default(2.00);
            $table->unsignedInteger('price_lock_minutes')->default(10);
            $table->unsignedInteger('rate_limit_per_min')->default(120);
            $table->json('allowed_category_ids')->nullable();
            $table->string('api_status', 20)->default('ACTIVE');
            $table->timestamps();
            $table->softDeletes();
        });

        $m1 = require database_path('migrations/2026_11_29_000001_create_wholesaler_routing_tables.php');
        $m1->up();
        $m3 = require database_path('migrations/2026_11_29_000003_create_api_logs_table_on_logs_db.php');
        $m3->up();
    }

    public function test_deduplication_matches_exact_upc_and_queues_fuzzy_matches(): void
    {
        $w1 = $this->makeWholesaler('Wholesaler A', 'w-a', 'https://wa.test/api');
        $w2 = $this->makeWholesaler('Wholesaler B', 'w-b', 'https://wb.test/api');

        $dedup = app(ProductDeduplicationService::class);

        $r1 = $dedup->ingest($w1, new WholesalerCatalogItemData(
            wholesalerSku: 'WA-100',
            title: 'iPhone 15 128GB Black',
            wholesalePrice: 800.00,
            currentStock: 50,
            upcEan: '194253000111',
            brandName: 'Apple',
        ));
        $this->assertSame('created_master', $r1['action']);

        // Exact UPC match from second wholesaler merges into same Master SKU
        $r2 = $dedup->ingest($w2, new WholesalerCatalogItemData(
            wholesalerSku: 'WB-999',
            title: 'Apple iPhone 15 128GB Midnight Black',
            wholesalePrice: 790.00,
            currentStock: 30,
            upcEan: '194253000111',
            brandName: 'Apple',
        ));
        $this->assertSame('matched_exact', $r2['action']);
        $this->assertSame($r1['master_product']->id, $r2['master_product']->id);

        $master = MasterProduct::findOrFail($r1['master_product']->id);
        $this->assertSame(80, $master->total_available_stock);
        $this->assertEquals(790.00, (float) $master->base_price);

        // Fuzzy title match without UPC queues into product_dedup_reviews
        $r3 = $dedup->ingest($w2, new WholesalerCatalogItemData(
            wholesalerSku: 'WB-FUZZY',
            title: 'iPhone 15 128GB Black Edition',
            wholesalePrice: 810.00,
            currentStock: 10,
        ));
        $this->assertSame('queued_review', $r3['action']);
        $this->assertInstanceOf(ProductDedupReview::class, $r3['review']);
    }

    public function test_smart_routing_auto_failover_releases_stock_and_logs_attempts(): void
    {
        $w1 = $this->makeWholesaler('Primary Stock W1', 'w-1', 'https://w1.test/api');
        $w2 = $this->makeWholesaler('Backup W2', 'w-2', 'https://w2.test/api');

        $dedup = app(ProductDeduplicationService::class);
        $ingested = $dedup->ingest($w1, new WholesalerCatalogItemData('SKU-1', 'Galaxy S24', 500.00, 100, '880111222333'));
        $dedup->ingest($w2, new WholesalerCatalogItemData('SKU-2', 'Galaxy S24', 505.00, 40, '880111222333'));
        $master = $ingested['master_product'];

        $reseller = $this->makeReseller('secret-123', webhookUrl: 'https://reseller.test/hook');

        Http::fake([
            'https://w1.test/api/orders' => Http::response(['message' => 'Upstream crash'], 500),
            'https://w2.test/api/orders' => Http::response([
                'order_id' => 'W2-ORD-777',
                'tracking_number' => 'TRK-W2-777',
                'carrier' => 'RedX',
            ], 200),
            'https://reseller.test/hook' => Http::response(['ok' => true], 200),
        ]);

        // Place order via REST API (runs sync queue -> routes -> fails over W1 -> places on W2 -> calls webhook)
        $response = $this->withHeaders([
            'X-API-KEY' => $reseller->api_key,
            'X-API-SECRET' => 'secret-123',
        ])->postJson('/api/v1/orders', [
            'reseller_order_id' => 'RES-ORD-1001',
            'items' => [['master_sku' => $master->master_sku, 'quantity' => 5]],
            'shipping_address' => [
                'name' => 'Rahim',
                'street' => '12 Gulshan Ave',
                'city' => 'Dhaka',
                'zip' => '1212',
                'phone' => '+8801700000000',
            ],
        ]);

        $response->assertStatus(202)->assertJsonPath('success', true);
        $orderId = $response->json('order_id');

        $order = RoutedOrder::with('routings')->findOrFail($orderId);
        $this->assertSame(RoutedOrder::STATUS_PLACED, $order->status);
        $this->assertSame('TRK-W2-777', $order->tracking_number);
        $this->assertCount(2, $order->routings);
        $this->assertSame(OrderRouting::STATUS_FAILED, $order->routings[0]->status);
        $this->assertSame('HTTP_5XX', $order->routings[0]->error_code);
        $this->assertSame(OrderRouting::STATUS_SUCCESS, $order->routings[1]->status);

        // Verify W1 stock fully released back to 100 and W2 deducted to 35
        $wp1 = WholesalerProduct::where('wholesaler_id', $w1->id)->firstOrFail();
        $wp2 = WholesalerProduct::where('wholesaler_id', $w2->id)->firstOrFail();
        $this->assertSame(100, $wp1->current_stock);
        $this->assertSame(0, $wp1->reserved_stock);
        $this->assertSame(35, $wp2->current_stock);
        $this->assertSame(0, $wp2->reserved_stock);

        // Verify double-entry movements and mysql2 api_logs
        $this->assertTrue(StockMovement::where('wholesaler_product_id', $wp1->id)->where('movement_type', StockMovement::TYPE_RELEASED)->exists());
        $this->assertTrue(StockMovement::where('wholesaler_product_id', $wp2->id)->where('movement_type', StockMovement::TYPE_COMMITTED)->exists());
        $this->assertGreaterThanOrEqual(3, ApiLog::count());

        // Idempotent duplicate order returns 200 with same order_id
        $dup = $this->withHeaders([
            'X-API-KEY' => $reseller->api_key,
            'X-API-SECRET' => 'secret-123',
        ])->postJson('/api/v1/orders', [
            'reseller_order_id' => 'RES-ORD-1001',
            'items' => [['master_sku' => $master->master_sku, 'quantity' => 5]],
            'shipping_address' => [
                'name' => 'Rahim',
                'street' => '12 Gulshan Ave',
                'city' => 'Dhaka',
                'phone' => '+8801700000000',
            ],
        ]);
        $dup->assertStatus(200)->assertJsonPath('order_id', $orderId);
    }

    public function test_split_order_fulfills_across_two_wholesalers_when_allowed(): void
    {
        $w1 = $this->makeWholesaler('Split W1', 'sw-1', 'https://sw1.test/api');
        $w2 = $this->makeWholesaler('Split W2', 'sw-2', 'https://sw2.test/api');

        $dedup = app(ProductDeduplicationService::class);
        $ingested = $dedup->ingest($w1, new WholesalerCatalogItemData('SW-1', 'Monitor 27', 200.00, 6, '999000111'));
        $dedup->ingest($w2, new WholesalerCatalogItemData('SW-2', 'Monitor 27', 200.00, 6, '999000111'));
        $master = $ingested['master_product'];

        $reseller = $this->makeReseller('split-sec', splitAllowed: true);

        Http::fake([
            'https://sw1.test/api/orders' => Http::response(['order_id' => 'SW1-1'], 200),
            'https://sw2.test/api/orders' => Http::response(['order_id' => 'SW2-2'], 200),
        ]);

        $res = $this->withHeaders([
            'X-API-KEY' => $reseller->api_key,
            'X-API-SECRET' => 'split-sec',
        ])->postJson('/api/v1/orders', [
            'reseller_order_id' => 'SPLIT-1',
            'items' => [['master_sku' => $master->master_sku, 'quantity' => 10]],
            'shipping_address' => ['name' => 'Test', 'street' => 'Road 1', 'city' => 'Dhaka', 'phone' => '01711000000'],
        ]);

        $res->assertStatus(202);
        $order = RoutedOrder::with('routings')->findOrFail($res->json('order_id'));
        $this->assertSame(RoutedOrder::STATUS_PLACED, $order->status);
        $this->assertTrue($order->is_split);
        $this->assertCount(2, $order->routings);
        $this->assertSame(10, $order->routings->sum('allocated_quantity'));
    }

    public function test_cost_slippage_exceeding_threshold_holds_order_for_review(): void
    {
        $w1 = $this->makeWholesaler('Slip W1', 'sl-1', 'https://sl1.test/api');
        $dedup = app(ProductDeduplicationService::class);
        $ingested = $dedup->ingest($w1, new WholesalerCatalogItemData('SL-1', 'Router AX', 100.00, 20, '777888999'));
        $master = $ingested['master_product'];
        $reseller = $this->makeReseller('slip-sec', maxSlippage: 2.00);

        // Lock price at 100 via pricing quote
        app(ResellerPricingService::class)->quoteAndLock($reseller, $master);

        // Wholesaler spikes price to 110 (+10% > 2% threshold) before routing executes
        WholesalerProduct::where('wholesaler_id', $w1->id)->update(['wholesale_price' => 110.00]);

        $res = $this->withHeaders([
            'X-API-KEY' => $reseller->api_key,
            'X-API-SECRET' => 'slip-sec',
        ])->postJson('/api/v1/orders', [
            'reseller_order_id' => 'SLIP-1',
            'items' => [['master_sku' => $master->master_sku, 'quantity' => 2]],
            'shipping_address' => ['name' => 'Test', 'street' => 'Road 1', 'city' => 'Dhaka', 'phone' => '01711000000'],
        ]);

        $res->assertStatus(202);
        $order = RoutedOrder::findOrFail($res->json('order_id'));
        $this->assertSame(RoutedOrder::STATUS_REVIEW_REQUIRED, $order->status);

        // Admin approves slippage -> routes cleanly
        Http::fake(['https://sl1.test/api/orders' => Http::response(['order_id' => 'SL1-OK'], 200)]);
        $reRouted = app(SmartOrderRoutingService::class)->route($order, ignoreSlippage: true);
        $this->assertSame(RoutedOrder::STATUS_PLACED, $reRouted->status);
    }

    private function makeWholesaler(string $name, string $slug, string $url): Wholesaler
    {
        return Wholesaler::create([
            'name' => $name,
            'slug' => $slug,
            'adapter_driver' => 'generic_rest',
            'api_base_url' => $url,
            'api_credentials' => ['api_key' => 'k'],
            'priority_score' => 50,
            'health_score' => 100.00,
            'status' => Wholesaler::STATUS_ACTIVE,
        ]);
    }

    private function makeReseller(
        string $plainSecret,
        bool $splitAllowed = false,
        float $maxSlippage = 2.00,
        ?string $webhookUrl = null,
    ): Reseller {
        return Reseller::create([
            'name' => 'Demo Reseller',
            'phone' => '01700000000',
            'api_key' => 'str_live_'.bin2hex(random_bytes(8)),
            'api_secret_hash' => Hash::make($plainSecret),
            'margin_type' => 'PERCENTAGE',
            'margin_value' => 15.00,
            'webhook_url' => $webhookUrl,
            'webhook_secret' => 'wh_sec_test',
            'split_allowed' => $splitAllowed,
            'max_slippage_percent' => $maxSlippage,
            'price_lock_minutes' => 10,
            'rate_limit_per_min' => 120,
            'api_status' => 'ACTIVE',
        ]);
    }
}
