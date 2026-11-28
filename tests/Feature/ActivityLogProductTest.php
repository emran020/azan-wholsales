<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Brand;
use App\Models\Category;
use App\Models\File;
use App\Models\Product;
use App\Models\PurchaseItem;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\MeilisearchProductService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ActivityLogProductTest extends TestCase
{
    private User $creator;

    private User $editor;

    private Brand $brand;

    private Category $categoryOne;

    private Category $categoryTwo;

    private Warehouse $warehouse;

    protected function setUp(): void
    {
        parent::setUp();

        if (! defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        // Isolated two-database setup: main DB + dedicated logs DB (mirrors mysql + mysql2).
        config([
            'database.default'                        => 'activity_test_main',
            'database.connections.activity_test_main' => [
                'driver'   => 'sqlite',
                'database' => ':memory:',
                'prefix'   => '',
            ],
            'database.connections.activity_test_logs' => [
                'driver'   => 'sqlite',
                'database' => ':memory:',
                'prefix'   => '',
            ],
            'activitylog.enabled'             => true,
            'activitylog.database_connection' => 'activity_test_logs',
            'activitylog.fail_silently'       => false,
        ]);

        $this->buildMainSchema();

        $logsMigration = require database_path('migrations/2026_11_14_000001_ensure_activity_log_table_on_logs_db.php');
        $logsMigration->up();

        Role::create(['name' => 'SuperAdmin', 'guard_name' => 'web']);

        $permMigration = require database_path('migrations/2026_11_14_000002_seed_activity_log_permissions.php');
        $permMigration->up();

        $permissions = [
            'products-list',
            'products-create',
            'products-edit',
            'products-delete',
            'group-products-list',
            'group-products-create',
            'group-products-edit',
            'group-products-delete',
            'combo-products-list',
            'combo-products-create',
            'combo-products-edit',
            'combo-products-delete',
        ];
        foreach ($permissions as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->creator = User::create([
            'name'     => 'Product Creator Admin',
            'email'    => 'product-creator@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->creator->assignRole('SuperAdmin');
        $this->creator->givePermissionTo($permissions);

        $this->editor = User::create([
            'name'     => 'Product Editor Admin',
            'email'    => 'product-editor@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->editor->assignRole('SuperAdmin');
        $this->editor->givePermissionTo($permissions);

        $this->brand = Brand::create([
            'brand_name' => 'Test Brand',
            'slug'       => 'test-brand',
            'status'     => 1,
            'status_2'   => 0,
        ]);

        $this->categoryOne = Category::create([
            'name'   => 'Skincare',
            'slug'   => 'skincare',
            'status' => 1,
        ]);

        $this->categoryTwo = Category::create([
            'name'   => 'Cleansers',
            'slug'   => 'cleansers',
            'status' => 1,
        ]);

        $this->warehouse = Warehouse::create([
            'name'   => 'Online Warehouse',
            'status' => 1,
        ]);

        $this->mock(MeilisearchProductService::class, static function ($mock): void {
            $mock->shouldReceive('indexProduct')->zeroOrMoreTimes();
            $mock->shouldReceive('deleteProduct')->zeroOrMoreTimes();
        });
    }

    private function buildMainSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('slug');
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('brand_category', function (Blueprint $table) {
            $table->unsignedBigInteger('brand_id');
            $table->unsignedBigInteger('category_id');
        });

        Schema::create('category_product', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('category_id');
        });

        Schema::create('warehouses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('product_size_id')->nullable();
            $table->unsignedBigInteger('product_color_id')->nullable();
            $table->unsignedBigInteger('manufacture_country_id')->nullable();
            $table->unsignedBigInteger('product_availability_id')->nullable();
            $table->unsignedBigInteger('product_unit_id')->nullable();
            $table->integer('product_type')->default(1);
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->decimal('cost_price', 12, 2)->default(0);
            $table->decimal('wholesale_price', 12, 2)->default(0);
            $table->boolean('top_selling')->default(0);
            $table->decimal('stock_aleart', 12, 2)->nullable();
            $table->boolean('buy_with_point')->nullable();
            $table->string('shipping_type')->nullable();
            $table->integer('flat_rate_value')->nullable();
            $table->boolean('stock_avilability')->default(1);
            $table->string('weight')->nullable();
            $table->string('length')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->integer('tax_rate')->nullable();
            $table->integer('featured')->nullable();
            $table->string('hsn_code')->nullable();
            $table->string('visibility')->nullable();
            $table->integer('group_display_type')->nullable();
            $table->date('product_created_date')->nullable();
            $table->date('product_exp_date')->nullable();
            $table->string('mfr_part_number')->nullable();
            $table->string('packaging')->nullable();
            $table->string('manual')->nullable();
            $table->longText('description')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('specifications')->nullable();
            $table->longText('warning')->nullable();
            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('hide_shop')->default(0);
            $table->boolean('hide_pos')->default(0);
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('warehouse_id')->nullable();
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('price_2', 12, 2)->default(0);
            $table->decimal('offer_price', 12, 2)->default(0);
            $table->decimal('offer_price_2', 12, 2)->default(0);
            $table->integer('quantity')->default(0);
            $table->string('offer_start_date')->nullable();
            $table->string('offer_start_date_2')->nullable();
            $table->string('offer_end_date')->nullable();
            $table->string('offer_end_date_2')->nullable();
            $table->decimal('tier_price_one', 12, 2)->default(0);
            $table->integer('tier_quantity_one')->default(0);
            $table->decimal('tier_price_two', 12, 2)->default(0);
            $table->integer('tier_quantity_two')->default(0);
            $table->decimal('tier_price_three', 12, 2)->default(0);
            $table->integer('tier_quantity_three')->default(0);
            $table->decimal('special_price_sh', 12, 2)->nullable();
            $table->decimal('special_price_eu', 12, 2)->nullable();
            $table->string('special_price_start_date_sh')->nullable();
            $table->string('special_price_end_date_sh')->nullable();
            $table->string('special_price_start_date_eu')->nullable();
            $table->string('special_price_end_date_eu')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('group_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_product_id');
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('combo_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('combo_product_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('offer_quantity')->default(1);
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('web_id')->default(1);
            $table->string('image')->nullable();
            $table->string('large_image')->nullable();
            $table->string('image_thumb')->nullable();
            $table->string('image_thumb2')->nullable();
            $table->integer('is_default')->default(0);
            $table->integer('priority')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_wishlists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity')->default(0);
            $table->decimal('total_cost', 12, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('quantity_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_update_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->decimal('mrp_price', 12, 2)->nullable();
            $table->decimal('wholesale_price', 12, 2)->nullable();
            $table->timestamps();
        });

        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type');
            $table->unsignedBigInteger('entity_id');
            $table->string('entity_field');
            $table->string('file_format')->nullable();
            $table->string('s3_key');
            $table->string('file_name')->nullable();
            $table->string('mime_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('disk')->default('s3');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->string('group_name')->nullable();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('name');
            $table->string('guard_name');
            $table->timestamps();
        });

        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
        });

        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
        });

        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
        });
    }

    public function test_single_product_lifecycle_updated_by_and_activities_are_logged(): void
    {
        $this->actingAs($this->creator);

        // 1. Create single product
        $createSession = [
            'product_type'            => 1,
            'name'                    => 'CeraVe Foaming Cleanser',
            'sku'                     => 'CRV-100',
            'slug'                    => 'cerave-foaming-cleanser',
            'brand_id'                => $this->brand->id,
            'cost_price'              => 800,
            'wholesale_price'         => 950,
            'status'                  => 1,
            'status_2'                => 0,
            'categories'              => [['category_id' => $this->categoryOne->id]],
            'prices'                  => [
                [
                    'warehouse_id'        => $this->warehouse->id,
                    'price'               => 1200,
                    'price_2'             => 1250,
                    'offer_price'         => 0,
                    'offer_price_2'       => 0,
                    'offer_start_date'    => null,
                    'offer_start_date_2'  => null,
                    'offer_end_date'      => null,
                    'offer_end_date_2'    => null,
                    'tier_price_one'      => 0,
                    'tier_quantity_one'   => 0,
                    'tier_price_two'      => 0,
                    'tier_quantity_two'   => 0,
                    'tier_price_three'    => 0,
                    'tier_quantity_three' => 0,
                ],
            ],
        ];

        $this->withSession(['product' => $createSession])
            ->post(route('admin.products.store'), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 0,
                'description'        => 'Gentle foaming facial cleanser',
                'meta_title'         => 'CeraVe Cleanser',
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertEquals($this->creator->id, $product->created_by);
        $this->assertNull($product->updated_by);

        $createdLog = ActivityLog::where('log_name', 'product')->where('event', 'created')->firstOrFail();
        $this->assertSame(Product::class, $createdLog->subject_type);
        $this->assertEquals($product->id, $createdLog->subject_id);
        $this->assertEquals($this->creator->id, $createdLog->causer_id);
        $this->assertSame('CeraVe Foaming Cleanser', $createdLog->newValues()['name']);
        $this->assertSame([$this->categoryOne->id], $createdLog->newValues()['category_ids']);
        $this->assertSame(1200, $createdLog->newValues()["warehouse_{$this->warehouse->id}.price"]);
        $this->assertSame('single', $createdLog->extraValues()['product_type']);
        $this->assertNotEmpty($createdLog->batch_uuid);

        // 2. Update product as a different user: updated_by must be stored, created_by preserved, only dirty fields logged
        $this->actingAs($this->editor);

        $updateSession = $createSession;
        $updateSession['nameeditcheck'] = 1;
        $updateSession['name'] = 'CeraVe Foaming Cleanser 236ml';
        $updateSession['wholesale_price'] = 1000;
        $updateSession['categories'] = [
            ['category_id' => $this->categoryOne->id],
            ['category_id' => $this->categoryTwo->id],
        ];
        $updateSession['prices'][0]['price'] = 1350;
        $updateSession['prices'][0]['price_2'] = 1400;

        $this->withSession(['product' => $updateSession])
            ->put(route('admin.products.update', $product->id), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 0,
                'description'        => 'Gentle foaming facial cleanser',
                'meta_title'         => 'CeraVe Cleanser',
            ])
            ->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertEquals($this->creator->id, $product->created_by, 'Original created_by must not be overwritten on update');
        $this->assertEquals($this->editor->id, $product->updated_by, 'updated_by must be populated on update');

        $updatedLog = ActivityLog::where('log_name', 'product')->where('event', 'updated')->firstOrFail();
        $this->assertEquals($this->editor->id, $updatedLog->causer_id);
        $this->assertSame('CeraVe Foaming Cleanser', $updatedLog->oldValues()['name']);
        $this->assertSame('CeraVe Foaming Cleanser 236ml', $updatedLog->newValues()['name']);
        $this->assertSame([$this->categoryOne->id], $updatedLog->oldValues()['category_ids']);
        $this->assertSame([$this->categoryOne->id, $this->categoryTwo->id], $updatedLog->newValues()['category_ids']);
        $this->assertSame(1200, $updatedLog->oldValues()["warehouse_{$this->warehouse->id}.price"]);
        $this->assertSame(1350, $updatedLog->newValues()["warehouse_{$this->warehouse->id}.price"]);
        $this->assertArrayNotHasKey('updated_by', $updatedLog->newValues());
        $this->assertArrayNotHasKey('meta_title', $updatedLog->newValues());

        // 3. No-op update should NOT create a duplicate updated log
        $this->withSession(['product' => $updateSession])
            ->put(route('admin.products.update', $product->id), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 0,
                'description'        => 'Gentle foaming facial cleanser',
                'meta_title'         => 'CeraVe Cleanser',
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame(1, ActivityLog::where('log_name', 'product')->where('event', 'updated')->count());

        // 4. Publish / Unpublish (Savers Pharma via invokable controllers + Eurasia via ProductController)
        $this->post(route('admin.product.unpublish', $product->id))->assertRedirect();
        $unpublishLog = ActivityLog::where('log_name', 'product')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 1], $unpublishLog->oldValues());
        $this->assertSame(['status' => 0], $unpublishLog->newValues());
        $this->assertStringContainsString('Savers Pharma status changed to Unpublished', $unpublishLog->description);

        $this->post(route('admin.product.publish', $product->id))->assertRedirect();
        $publishLog = ActivityLog::where('log_name', 'product')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 0], $publishLog->oldValues());
        $this->assertSame(['status' => 1], $publishLog->newValues());
        $this->assertStringContainsString('Savers Pharma status changed to Published', $publishLog->description);

        $this->get(route('admin.product.publish.eurasia', $product->id))->assertRedirect();
        $eurPublishLog = ActivityLog::where('log_name', 'product')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 0], $eurPublishLog->oldValues());
        $this->assertSame(['status_2' => 1], $eurPublishLog->newValues());
        $this->assertStringContainsString('Eurasia status changed to Published', $eurPublishLog->description);

        $this->get(route('admin.product.unpublish.eurasia', $product->id))->assertRedirect();
        $eurUnpublishLog = ActivityLog::where('log_name', 'product')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 1], $eurUnpublishLog->oldValues());
        $this->assertSame(['status_2' => 0], $eurUnpublishLog->newValues());
        $this->assertStringContainsString('Eurasia status changed to Unpublished', $eurUnpublishLog->description);

        // 5. Image deletion logs image_deleted against the parent Product
        Storage::fake('s3');
        $file = File::create([
            'entity_type'  => Product::class,
            'entity_id'    => $product->id,
            'entity_field' => 'image',
            'file_format'  => 'image',
            's3_key'       => 'public/products/' . $product->id . '/gallery/sample.jpg',
            'file_name'    => 'sample.jpg',
            'disk'         => 's3',
        ]);

        $this->postJson(route('admin.remove.product.image'), [
            'file_id' => $file->id,
        ], ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();

        $imgLog = ActivityLog::where('log_name', 'product')->where('event', 'image_deleted')->firstOrFail();
        $this->assertSame(Product::class, $imgLog->subject_type);
        $this->assertEquals($product->id, $imgLog->subject_id);
        $this->assertSame('public/products/' . $product->id . '/gallery/sample.jpg', $imgLog->oldValues()['s3_key']);

        // 6. Blocked delete when purchase attachment exists should NOT record a deleted log
        $purchaseItem = PurchaseItem::create([
            'product_id' => $product->id,
            'quantity'   => 10,
            'total_cost' => 8000,
        ]);

        $this->delete(route('admin.products.destroy', $product->id))->assertRedirect();
        $this->assertSame(0, ActivityLog::where('log_name', 'product')->where('event', 'deleted')->count());

        // 7. Actual delete once attachment removed records deleted log with snapshot
        $purchaseItem->forceDelete();
        $this->delete(route('admin.products.destroy', $product->id))->assertRedirect();

        $deletedLog = ActivityLog::where('log_name', 'product')->where('event', 'deleted')->firstOrFail();
        $this->assertSame('CeraVe Foaming Cleanser 236ml', $deletedLog->oldValues()['name']);
        $this->assertSame(1350, $deletedLog->oldValues()["warehouse_{$this->warehouse->id}.price"]);
    }

    public function test_group_product_lifecycle_updated_by_and_activities_are_logged(): void
    {
        $childOne = Product::create([
            'product_type' => 1,
            'brand_id'     => $this->brand->id,
            'name'         => 'Shade 01',
            'sku'          => 'SH-01',
            'slug'         => 'shade-01',
        ]);
        $childTwo = Product::create([
            'product_type' => 1,
            'brand_id'     => $this->brand->id,
            'name'         => 'Shade 02',
            'sku'          => 'SH-02',
            'slug'         => 'shade-02',
        ]);

        $this->actingAs($this->creator);

        $createSession = [
            'product_type' => 2,
            'name'         => 'Lipstick Group',
            'sku'          => 'GRP-01',
            'slug'         => 'lipstick-group',
            'brand_id'     => $this->brand->id,
            'categories'   => [['category_id' => $this->categoryOne->id]],
            'product_id'   => [['product_id' => $childOne->id]],
            'prices'       => [
                [
                    'warehouse_id'        => $this->warehouse->id,
                    'price'               => 0,
                    'offer_price'         => 0,
                    'quantity'            => 0,
                    'offer_start_date'    => null,
                    'offer_end_date'      => null,
                    'tier_price_one'      => 0,
                    'tier_quantity_one'   => 0,
                    'tier_price_two'      => 0,
                    'tier_quantity_two'   => 0,
                    'tier_price_three'    => 0,
                    'tier_quantity_three' => 0,
                ],
            ],
        ];

        $this->withSession(['product' => $createSession])
            ->post(route('admin.group-products.store'), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 1,
                'description'        => 'Group description',
            ])
            ->assertRedirect(route('admin.group-products.index'));

        $groupProduct = Product::where('product_type', 2)->firstOrFail();
        $this->assertEquals($this->creator->id, $groupProduct->created_by);
        $this->assertNull($groupProduct->updated_by);

        $createdLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'created')
            ->where('subject_id', $groupProduct->id)
            ->firstOrFail();
        $this->assertSame('group', $createdLog->extraValues()['product_type']);
        $this->assertSame([$childOne->id], $createdLog->newValues()['group_product_ids']);

        // Update as editor
        $this->actingAs($this->editor);
        $updateSession = $createSession;
        $updateSession['name'] = 'Lipstick Group Updated';
        $updateSession['product_id'] = [
            ['product_id' => $childOne->id],
            ['product_id' => $childTwo->id],
        ];

        $this->withSession(['product' => $updateSession])
            ->put(route('admin.group-products.update', $groupProduct->id), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 1,
                'description'        => 'Group description',
            ])
            ->assertRedirect(route('admin.group-products.index'));

        $groupProduct->refresh();
        $this->assertEquals($this->creator->id, $groupProduct->created_by);
        $this->assertEquals($this->editor->id, $groupProduct->updated_by);

        $updatedLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'updated')
            ->where('subject_id', $groupProduct->id)
            ->firstOrFail();
        $this->assertSame('Lipstick Group', $updatedLog->oldValues()['name']);
        $this->assertSame('Lipstick Group Updated', $updatedLog->newValues()['name']);
        $this->assertSame([$childOne->id], $updatedLog->oldValues()['group_product_ids']);
        $this->assertSame([$childOne->id, $childTwo->id], $updatedLog->newValues()['group_product_ids']);

        // Delete group product
        $this->delete(route('admin.group-products.destroy', $groupProduct->id))->assertRedirect();

        $deletedLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'deleted')
            ->where('subject_id', $groupProduct->id)
            ->firstOrFail();
        $this->assertSame([$childOne->id, $childTwo->id], $deletedLog->oldValues()['group_product_ids']);
    }

    public function test_combo_product_lifecycle_updated_by_status_and_activities_are_logged(): void
    {
        $itemOne = Product::create([
            'product_type' => 1,
            'brand_id'     => $this->brand->id,
            'name'         => 'Serum',
            'sku'          => 'SRM-01',
            'slug'         => 'serum',
        ]);
        $itemTwo = Product::create([
            'product_type' => 1,
            'brand_id'     => $this->brand->id,
            'name'         => 'Moisturizer',
            'sku'          => 'MST-01',
            'slug'         => 'moisturizer',
        ]);

        $this->actingAs($this->creator);

        $createSession = [
            'product_type' => 3,
            'name'         => 'Glow Routine Combo',
            'sku'          => 'CMB-01',
            'slug'         => 'glow-routine-combo',
            'brand_id'     => $this->brand->id,
            'categories'   => [['category_id' => $this->categoryOne->id]],
            'product_id'   => [
                ['product_id' => $itemOne->id, 'offer_quantity' => 1],
            ],
            'prices'       => [
                [
                    'warehouse_id'        => $this->warehouse->id,
                    'price'               => 2000,
                    'price_2'             => 2100,
                    'offer_price'         => 1800,
                    'offer_price_2'       => 1900,
                    'quantity'            => 10,
                    'offer_start_date'    => null,
                    'offer_start_date_2'  => null,
                    'offer_end_date'      => null,
                    'offer_end_date_2'    => null,
                    'tier_price_one'      => 0,
                    'tier_quantity_one'   => 0,
                    'tier_price_two'      => 0,
                    'tier_quantity_two'   => 0,
                    'tier_price_three'    => 0,
                    'tier_quantity_three' => 0,
                ],
            ],
        ];

        $this->withSession(['product' => $createSession])
            ->post(route('admin.combo-products.store'), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 0,
                'description'        => 'Combo description',
            ])
            ->assertRedirect(route('admin.combo-products.index'));

        $comboProduct = Product::where('product_type', 3)->firstOrFail();
        $this->assertEquals($this->creator->id, $comboProduct->created_by);
        $this->assertNull($comboProduct->updated_by);

        $createdLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'created')
            ->where('subject_id', $comboProduct->id)
            ->firstOrFail();
        $this->assertSame('combo', $createdLog->extraValues()['product_type']);
        $this->assertSame([['product_id' => $itemOne->id, 'offer_quantity' => 1]], $createdLog->newValues()['combo_items']);

        // Update combo as editor
        $this->actingAs($this->editor);
        $updateSession = $createSession;
        $updateSession['name'] = 'Glow Routine Combo Pro';
        $updateSession['product_id'] = [
            ['product_id' => $itemOne->id, 'offer_quantity' => 1],
            ['product_id' => $itemTwo->id, 'offer_quantity' => 2],
        ];
        $updateSession['prices'][0]['price'] = 2400;

        $this->withSession(['product' => $updateSession])
            ->put(route('admin.combo-products.update', $comboProduct->id), [
                'visibility'         => 'CatalogSearch',
                'group_display_type' => 0,
                'description'        => 'Combo description',
            ])
            ->assertRedirect(route('admin.combo-products.index'));

        $comboProduct->refresh();
        $this->assertEquals($this->creator->id, $comboProduct->created_by);
        $this->assertEquals($this->editor->id, $comboProduct->updated_by);

        $updatedLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'updated')
            ->where('subject_id', $comboProduct->id)
            ->firstOrFail();
        $this->assertSame('Glow Routine Combo', $updatedLog->oldValues()['name']);
        $this->assertSame('Glow Routine Combo Pro', $updatedLog->newValues()['name']);
        $this->assertSame(2000, $updatedLog->oldValues()["warehouse_{$this->warehouse->id}.price"]);
        $this->assertSame(2400, $updatedLog->newValues()["warehouse_{$this->warehouse->id}.price"]);
        $this->assertCount(2, $updatedLog->newValues()['combo_items']);

        // Combo publish/unpublish (Savers Pharma & Eurasia)
        $this->get(route('admin.product.unpublishcombo', $comboProduct->id))->assertRedirect();
        $this->get(route('admin.product.publishcombo', $comboProduct->id))->assertRedirect();
        $this->get(route('admin.product.publishcombo.eurasia', $comboProduct->id))->assertRedirect();
        $this->get(route('admin.product.unpublishcombo.eurasia', $comboProduct->id))->assertRedirect();

        $this->assertSame(
            4,
            ActivityLog::where('log_name', 'product')
                ->where('event', 'status_changed')
                ->where('subject_id', $comboProduct->id)
                ->count()
        );

        // Delete combo product
        $this->delete(route('admin.combo-products.destroy', $comboProduct->id))->assertRedirect();

        $deletedLog = ActivityLog::where('log_name', 'product')
            ->where('event', 'deleted')
            ->where('subject_id', $comboProduct->id)
            ->firstOrFail();
        $this->assertSame('Glow Routine Combo Pro', $deletedLog->oldValues()['name']);
        $this->assertCount(2, $deletedLog->oldValues()['combo_items']);
    }
}
