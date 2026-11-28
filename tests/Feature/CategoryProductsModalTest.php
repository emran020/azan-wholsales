<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductForm;
use App\Models\ProductPrice;
use App\Models\ProductUnit;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class CategoryProductsModalTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        if (! defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        config([
            'database.default' => 'category_products_test',
            'database.connections.category_products_test' => [
                'driver'   => 'sqlite',
                'database' => ':memory:',
                'prefix'   => '',
            ],
            'activitylog.enabled' => false,
        ]);

        $this->buildSchema();

        Role::create(['name' => 'SuperAdmin', 'guard_name' => 'web']);

        foreach ([
            'categories-list',
            'categories-create',
            'categories-edit',
            'categories-delete',
            'products-list',
            'products-edit',
            'medicine-products-list',
            'medicine-products-edit',
        ] as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->admin = User::create([
            'name'     => 'Category Admin',
            'email'    => 'category-admin@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->admin->givePermissionTo(['categories-list', 'categories-edit', 'products-edit', 'medicine-products-edit']);
    }

    private function buildSchema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->tinyInteger('status')->default(1);
            $table->rememberToken();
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

        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('brand_name');
            $table->string('slug')->nullable();
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('web_id')->default(1);
            $table->string('code')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->string('cover_photo')->nullable();
            $table->string('banner_photo')->nullable();
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('category_product', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('product_id');
        });

        Schema::create('product_forms', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('product_units', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->unsignedBigInteger('product_form_id')->nullable();
            $table->unsignedBigInteger('product_unit_id')->nullable();
            $table->integer('pack_size')->nullable();
            $table->integer('product_type')->nullable()->default(1);
            $table->integer('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('warehouse_id')->default(1);
            $table->decimal('price', 10, 2)->default(0);
            $table->integer('quantity')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_wishlists', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->integer('web_id')->default(1);
            $table->string('image')->nullable();
            $table->boolean('is_default')->default(false);
            $table->integer('priority')->default(0);
            $table->timestamps();
            $table->softDeletes();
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
            $table->timestamps();
        });
    }

    public function test_categories_index_and_show_exclude_type_4_products_and_render_site_tags(): void
    {
        $parentCategory = Category::create(['name' => 'Healthcare Devices', 'slug' => 'healthcare-devices', 'status' => 1, 'status_2' => 1]);
        $childCategory = Category::create(['parent_id' => $parentCategory->id, 'name' => 'Monitors', 'slug' => 'monitors', 'status' => 1, 'status_2' => 0]);
        $eurasiaCategory = Category::create(['name' => 'Skin Care', 'slug' => 'skin-care', 'status' => 0, 'status_2' => 1]);
        $unpublishCategory = Category::create(['name' => 'Hidden Category', 'slug' => 'hidden-category', 'status' => 0, 'status_2' => 0]);

        $brand = Brand::create(['brand_name' => 'Omron', 'slug' => 'omron']);
        $box = ProductForm::create(['name' => 'Device', 'status' => 'active']);
        $unit = ProductUnit::create(['name' => 'Box']);

        $bpMonitor = Product::create([
            'sku'             => 'DEV-BP-01',
            'name'            => 'BP Monitor',
            'slug'            => 'bp-monitor',
            'brand_id'        => $brand->id,
            'product_form_id' => $box->id,
            'product_unit_id' => $unit->id,
            'pack_size'       => 1,
            'product_type'    => 1,
            'status'          => 1,
        ]);
        // Duplicate pivot row on $parentCategory to ensure distinct counting and listing
        DB::table('category_product')->insert([
            ['category_id' => $parentCategory->id, 'product_id' => $bpMonitor->id],
            ['category_id' => $parentCategory->id, 'product_id' => $bpMonitor->id],
            ['category_id' => $unpublishCategory->id, 'product_id' => $bpMonitor->id],
        ]);
        ProductPrice::create(['product_id' => $bpMonitor->id, 'warehouse_id' => 1, 'price' => 3500.00]);

        $thermometer = Product::create([
            'sku'          => 'DEV-THERM-01',
            'name'         => 'Digital Thermometer',
            'slug'         => 'digital-thermometer',
            'brand_id'     => $brand->id,
            'product_type' => 2,
            'status'       => 0,
        ]);
        $thermometer->categories()->attach([$parentCategory->id]);
        ProductPrice::create(['product_id' => $thermometer->id, 'warehouse_id' => 1, 'price' => 250.00]);

        // product_type = 4 (Medicine) MUST NOT be counted or displayed in any category
        $medicineProduct = Product::create([
            'sku'          => 'MED-NAPA-500',
            'name'         => 'Napa 500mg',
            'slug'         => 'napa-500mg',
            'product_type' => 4,
            'status'       => 1,
        ]);
        $medicineProduct->categories()->attach([$parentCategory->id, $childCategory->id]);

        // Soft-deleted product must not be counted or listed
        $deletedProduct = Product::create([
            'sku'          => 'DEV-DEL-001',
            'name'         => 'Deleted Device',
            'product_type' => 1,
        ]);
        $deletedProduct->categories()->attach([$parentCategory->id]);
        $deletedProduct->delete();

        // Product only in another category
        $lotion = Product::create([
            'sku'          => 'SKIN-01',
            'name'         => 'Moisturizing Lotion',
            'product_type' => 1,
        ]);
        $lotion->categories()->attach([$eurasiaCategory->id]);

        // 1. Index renders distinct non-type-4 product counts (parentCategory has 2, NOT 3; childCategory has 0)
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Healthcare Devices')
            ->assertSee('Show Products (2)')
            ->assertSee('Show Products (1)')
            ->assertDontSee('Show Products (3)');

        // 2. AJAX show endpoint returns only non-deleted, non-type-4 products in a clean table modal
        $showResponse = $this->actingAs($this->admin)
            ->getJson(route('admin.categories.show', $parentCategory->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'category_id'   => $parentCategory->id,
                'category_name' => 'Healthcare Devices',
                'total'         => 2,
            ])
            ->assertSee('BP Monitor')
            ->assertSee('DEV-BP-01')
            ->assertSee('Digital Thermometer')
            ->assertSee('DEV-THERM-01')
            ->assertSee('Omron')
            ->assertSee('Box of 1 Device')
            ->assertSee('Hidden Category')
            ->assertDontSee('Napa 500mg')
            ->assertDontSee('MED-NAPA-500')
            ->assertDontSee('Deleted Device')
            ->assertDontSee('Moisturizing Lotion');

        $modalHtml = (string) $showResponse->json('html');
        $this->assertStringContainsString(route('admin.product.all_details', $bpMonitor->id), $modalHtml);
        $this->assertStringContainsString(route('admin.product.all_details', $thermometer->id), $modalHtml);
        $this->assertStringNotContainsString('category_modal_assign_category_id', $modalHtml);
        $this->assertStringNotContainsString('js-category-select-all-products', $modalHtml);
        $this->assertStringNotContainsString('js-category-product-checkbox', $modalHtml);

        // 3. In-modal keyword search filters products by SKU / Name
        $this->actingAs($this->admin)
            ->getJson(route('admin.categories.show', ['category' => $parentCategory->id, 'keyword' => 'DEV-THERM']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson(['total' => 1])
            ->assertSee('Digital Thermometer')
            ->assertDontSee('BP Monitor');

        // 4. Unauthorized user cannot access category products endpoint
        $unauthorized = User::create([
            'name'     => 'No Access',
            'email'    => 'no-access@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);

        $this->actingAs($unauthorized)
            ->getJson(route('admin.categories.show', $parentCategory->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertForbidden();
    }

    public function test_categories_index_filters_and_sorting_work_correctly(): void
    {
        $rootPublishedBoth = Category::create([
            'code'     => 'CAT-ALL',
            'name'     => 'Alpha Devices',
            'slug'     => 'alpha-devices',
            'status'   => 1,
            'status_2' => 1,
        ]);
        $childSaversOnly = Category::create([
            'parent_id' => $rootPublishedBoth->id,
            'code'      => 'CAT-SAV',
            'name'      => 'Beta Monitors',
            'slug'      => 'beta-monitors',
            'status'    => 1,
            'status_2'  => 0,
        ]);
        $rootEurasiaOnly = Category::create([
            'code'     => 'CAT-EUR',
            'name'     => 'Gamma Beauty',
            'slug'     => 'gamma-beauty',
            'status'   => 0,
            'status_2' => 1,
        ]);
        $rootUnpublished = Category::create([
            'code'     => 'CAT-UNP',
            'name'     => 'Delta Empty',
            'slug'     => 'delta-empty',
            'status'   => 0,
            'status_2' => 0,
        ]);

        $p1 = Product::create(['sku' => 'SKU-1', 'name' => 'Prod 1', 'product_type' => 1]);
        $p2 = Product::create(['sku' => 'SKU-2', 'name' => 'Prod 2', 'product_type' => 1]);
        $medOnly = Product::create(['sku' => 'MED-1', 'name' => 'Med 1', 'product_type' => 4]);

        $p1->categories()->attach([$rootPublishedBoth->id, $childSaversOnly->id]);
        $p2->categories()->attach([$rootPublishedBoth->id]);
        // Only a type-4 medicine product on $rootUnpublished -> must count as "without_products"
        $medOnly->categories()->attach([$rootUnpublished->id]);

        // 1. Filter by parent_id = root
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['parent_id' => 'root']))
            ->assertOk()
            ->assertSee('Alpha Devices')
            ->assertSee('Gamma Beauty')
            ->assertSee('Delta Empty')
            ->assertDontSee('<td>Beta Monitors</td>', false);

        // 2. Filter by specific parent_id
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['parent_id' => $rootPublishedBoth->id]))
            ->assertOk()
            ->assertSee('Beta Monitors')
            ->assertDontSee('Gamma Beauty')
            ->assertDontSee('Delta Empty');

        // 3. Filter by status (SaversPharma) = 1 and status_2 (Eurasia) = 0
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['status' => '1', 'status_2' => '0']))
            ->assertOk()
            ->assertSee('Beta Monitors')
            ->assertDontSee('Gamma Beauty')
            ->assertDontSee('Delta Empty');

        // 4. Filter by has_products = with_products (only non-type-4 products count)
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['has_products' => 'with_products']))
            ->assertOk()
            ->assertSee('Alpha Devices')
            ->assertSee('Beta Monitors')
            ->assertDontSee('Gamma Beauty')
            ->assertDontSee('Delta Empty');

        // 5. Filter by has_products = without_products (includes category that only has type-4 medicine)
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['has_products' => 'without_products']))
            ->assertOk()
            ->assertSee('Gamma Beauty')
            ->assertSee('Delta Empty')
            ->assertDontSee('CAT-ALL')
            ->assertDontSee('CAT-SAV');

        // 6. Sort by products_desc puts Alpha Devices (2) before Beta Monitors (1) before Gamma Beauty (0)
        $sortedResponse = $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['sort' => 'products_desc']))
            ->assertOk();
        $sortedResponse->assertSeeInOrder(['CAT-ALL', 'CAT-SAV']);

        // 7. Search with no match shows empty-state row
        $this->actingAs($this->admin)
            ->get(route('admin.categories.index', ['search' => 'NON-EXISTENT-XYZ']))
            ->assertOk()
            ->assertSee('No categories found matching your filter criteria.');
    }
}
