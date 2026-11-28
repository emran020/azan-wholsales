<?php

namespace Tests\Feature;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Repositories\MedicinePurchaseRepository;
use App\Services\MedicinePurchase\MedicinePurchaseCalculator;
use App\Services\MedicinePurchase\MedicinePurchasePackaging;
use App\Services\PurchaseService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class MedicinePurchasePackagingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // Never run fixture DDL against the configured development database.
        config(['database.default' => 'packaging_test', 'database.connections.packaging_test' => [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '',
        ]]);
        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->softDeletes();
        });
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->integer('brand_id')->nullable();
            $table->integer('product_unit_id');
            $table->integer('pack_size')->nullable();
            $table->integer('box_size')->nullable();
            $table->decimal('cost_price')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            foreach (['purchase_id', 'product_id', 'brand_id', 'warehouse_id', 'supplier_id', 'quantity', 'quantity_received', 'free_qty', 'created_by', 'status'] as $field) {
                $table->integer($field)->nullable();
            }
            foreach (['purchase_cost', 'previous_average_cost', 'tp', 'r_discount', 'f_discount_percent', 'f_discount_amount', 'vat_percent', 'vat_amount', 'total_cost'] as $field) {
                $table->decimal($field, 15, 2)->nullable();
            }
            foreach (['purchase_date', 'batch_no', 'expire_date'] as $field) {
                $table->string($field)->nullable();
            }
            $table->boolean('vat_on_free')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
        $migration = require database_path('migrations/2026_11_12_000001_add_medicine_packaging_to_purchase_items.php');
        $migration->up();
    }

    public static function boxSizeSources(): array
    {
        return ['saved product size' => [10], 'inferred from purchase' => [null]];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('boxSizeSources')]
    public function test_saved_packaging_survives_product_changes(?int $boxSize): void
    {
        DB::table('product_units')->insert(['id' => 1, 'name' => 'Tablet']);
        DB::table('products')->insert(['id' => 1, 'product_unit_id' => 1, 'pack_size' => 10, 'box_size' => $boxSize]);

        $service = Mockery::mock(PurchaseService::class);
        $service->shouldReceive('store')->once()->andReturnUsing(function ($data, $items) {
            $purchase = new Purchase(['id' => 1]);
            // Exercise the same persistence path as PurchaseService without changing stock/ledgers.
            $purchase->purchase_items()->createMany($items);

            return $purchase;
        });
        $repository = new MedicinePurchaseRepository(new MedicinePurchaseCalculator(), $service);
        $repository->store([
            'supplier_id' => 1, 'warehouse_id' => 1, 'purchase_date' => '2026-11-12', 'status' => 3,
            'items' => [['product_id' => 1, 'quantity' => 250, 'free_qty' => 10, 'tp' => 2, 'box' => 2.5]],
        ], 1);

        $item = PurchaseItem::firstOrFail();
        $snapshot = $item->medicinePackaging();
        $this->assertEquals(2.5, $snapshot['box_qty']);
        $this->assertEquals(25, $snapshot['strip_qty']);
        $this->assertEquals(200, $snapshot['box_tp']);
        $this->assertEquals(20, $snapshot['strip_tp']);
        $this->assertSame('Tablet', $snapshot['unit']);
        $this->assertEquals(260, $item->quantity);
        $this->assertEquals(10, DB::table('products')->where('id', 1)->value('box_size'));

        DB::table('products')->where('id', 1)->update(['pack_size' => 20, 'box_size' => 200]);
        DB::table('product_units')->where('id', 1)->update(['name' => 'Strip']);
        $this->assertSame($snapshot, $item->fresh()->medicinePackaging());
        DB::table('products')->delete();
        $this->assertSame($snapshot, $item->fresh()->medicinePackaging());
    }

    public function test_piece_pack_and_box_quantities_and_prices_follow_product_hierarchy(): void
    {
        $snapshot = MedicinePurchasePackaging::snapshot(400, 2, 10, 20, 'Piece');
        $this->assertEquals(200, $snapshot['box_size']);
        $this->assertEquals(2, $snapshot['box_qty']);
        $this->assertEquals(40, $snapshot['strip_qty']);
        $this->assertEquals(400, $snapshot['box_tp']);
        $this->assertEquals(20, $snapshot['strip_tp']);
    }

    public function test_box_price_entered_with_two_decimals_round_trips_exactly(): void
    {
        // 1234.56 per box of 250 units (25 strips of 10) => 4.93824 per piece.
        $snapshot = MedicinePurchasePackaging::snapshot(250, 4.93824, 10, 25, 'Piece');

        $this->assertEquals(250, $snapshot['box_size']);
        $this->assertEquals(1, $snapshot['box_qty']);
        $this->assertEquals(25, $snapshot['strip_qty']);
        $this->assertEquals(1234.56, $snapshot['box_tp']);
    }

    public function test_inapplicable_strip_values_stay_null_after_product_changes(): void
    {
        foreach ([['Strip', 10], [' STRIP ', 10], ['Tablet', 1], ['Tablet', null]] as [$unit, $size]) {
            $item = PurchaseItem::create(['medicine_packaging' => MedicinePurchasePackaging::snapshot(100, 2, $size, 100, $unit)]);
            $snapshot = $item->fresh()->medicinePackaging();
            $this->assertNull($snapshot['strip_qty']);
            $this->assertNull($snapshot['strip_tp']);
            $this->assertEquals(1, $snapshot['box_qty']);
            $this->assertEquals(200, $snapshot['box_tp']);
        }
    }

    public function test_legacy_items_keep_product_based_packaging_fallback(): void
    {
        DB::table('product_units')->insert(['id' => 1, 'name' => 'Tablet']);
        DB::table('products')->insert(['id' => 1, 'product_unit_id' => 1, 'pack_size' => 10, 'box_size' => 10]);
        $item = PurchaseItem::create(['product_id' => 1, 'quantity' => 110, 'free_qty' => 10, 'tp' => 2]);
        $snapshot = $item->fresh()->medicinePackaging();
        $this->assertEquals(1, $snapshot['box_qty']);
        $this->assertEquals(10, $snapshot['strip_qty']);
    }

    public function test_challan_uses_saved_sizes_quantities_and_prices(): void
    {
        $product = new Product(['name' => 'Medicine', 'pack_size' => 20, 'box_size' => 200]);
        foreach (['generic', 'productForm', 'brand'] as $relation) {
            $product->setRelation($relation, null);
        }
        $item = new PurchaseItem([
            'quantity' => 250, 'free_qty' => 0, 'tp' => 2, 'purchase_cost' => 2, 'total_cost' => 500,
            'medicine_packaging' => MedicinePurchasePackaging::snapshot(250, 2, 10, 10, 'Tablet'),
        ]);
        $item->setRelation('product', $product);
        $purchase = new Purchase([
            'id' => 1, 'purchase_date' => '2026-11-12', 'total_qty' => 250,
            'total_amount' => 500, 'net_total_amount' => 500,
        ]);
        $purchase->setRelation('purchase_items', collect([$item]));
        $purchase->setRelation('supplierPayments', collect());
        foreach (['supplier', 'warehouse', 'biller'] as $relation) {
            $purchase->setRelation($relation, null);
        }
        $html = view('admin.pages.purchases.medicine.pdf', compact('purchase'))->render();
        $this->assertStringContainsString('1×100 Tablet', $html);
        $this->assertStringNotContainsString('1×200', $html);

        // Batch, expiry, strip and cost columns are intentionally not part of the challan.
        foreach (['Batch', 'Expiry', 'Strip Qty', 'Strip TP', 'Unit Cost', 'Box Cost'] as $removedColumn) {
            $this->assertStringNotContainsString('<th>' . $removedColumn . '</th>', $html);
            $this->assertStringNotContainsString('<th class="right">' . $removedColumn . '</th>', $html);
        }

        $dom = new \DOMDocument();
        @$dom->loadHTML($html);
        $xpath = new \DOMXPath($dom);
        $this->assertSame(11, $xpath->query('(//table[@class="grid"])[1]/thead/tr/th')->length);
        $this->assertSame(11, $xpath->query('(//table[@class="grid"])[1]/tbody/tr/td')->length);
        $this->assertSame(10, $xpath->query('(//table[@class="grid"])[1]/tfoot/tr/td')->length); // First cell spans two columns.
    }
}
