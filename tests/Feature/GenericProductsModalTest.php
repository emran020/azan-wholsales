<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Generic;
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

class GenericProductsModalTest extends TestCase
{
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        if (! defined('LARAVEL_START')) {
            define('LARAVEL_START', microtime(true));
        }

        config([
            'database.default' => 'generic_products_test',
            'database.connections.generic_products_test' => [
                'driver'   => 'sqlite',
                'database' => ':memory:',
                'prefix'   => '',
            ],
            'activitylog.enabled' => false,
        ]);

        $this->buildSchema();

        Role::create(['name' => 'SuperAdmin', 'guard_name' => 'web']);

        foreach ([
            'generics-list',
            'generics-create',
            'generics-edit',
            'generics-delete',
            'medicine-products-list',
            'medicine-products-edit',
        ] as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->admin = User::create([
            'name'     => 'Generic Admin',
            'email'    => 'generic-admin@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->admin->givePermissionTo(['generics-list', 'medicine-products-list', 'medicine-products-edit']);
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

        Schema::create('generics', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('brief_description')->nullable();
            $table->boolean('is_controlled')->default(false);
            $table->boolean('is_antibiotics')->default(false);
            $table->string('status')->default('active');
            $table->string('approval_status')->default('approved');
            $table->timestamps();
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
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name');
            $table->string('slug')->nullable();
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

        $categoryGenericMigration = require database_path('migrations/2026_11_16_000001_create_category_generic_table.php');
        $categoryGenericMigration->up();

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
            $table->unsignedBigInteger('generic_id')->nullable();
            $table->unsignedBigInteger('product_form_id')->nullable();
            $table->unsignedBigInteger('product_unit_id')->nullable();
            $table->integer('pack_size')->nullable();
            $table->integer('product_type')->default(4);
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

    public function test_generics_index_displays_product_counts_and_show_endpoint_returns_generic_products(): void
    {
        $paracetamol = Generic::create([
            'name'            => 'Paracetamol',
            'status'          => 'active',
            'approval_status' => 'approved',
        ]);
        $azithromycin = Generic::create([
            'name'            => 'Azithromycin',
            'status'          => 'active',
            'approval_status' => 'approved',
        ]);

        $brand = Brand::create(['brand_name' => 'Beximco Pharma', 'slug' => 'beximco-pharma']);
        $parentCategory = Category::create(['name' => 'Fever & Pain', 'slug' => 'fever-pain', 'status' => 1]);
        $childCategory = Category::create(['parent_id' => $parentCategory->id, 'name' => 'Analgesics', 'slug' => 'analgesics', 'status' => 1]);
        $inactiveCategory = Category::create(['name' => 'Hidden Category', 'slug' => 'hidden-category', 'status' => 0]);
        $tablet = ProductForm::create(['name' => 'Tablet', 'status' => 'active']);
        $strip = ProductUnit::create(['name' => 'Strip']);

        $napa = Product::create([
            'sku'             => 'MED-NAPA-500',
            'name'            => 'Napa 500mg',
            'slug'            => 'napa-500mg',
            'brand_id'        => $brand->id,
            'generic_id'      => $paracetamol->id,
            'product_form_id' => $tablet->id,
            'product_unit_id' => $strip->id,
            'pack_size'       => 10,
            'product_type'    => 4,
            'status'          => 1,
        ]);
        $napa->categories()->attach([$childCategory->id, $inactiveCategory->id]);
        ProductPrice::create(['product_id' => $napa->id, 'warehouse_id' => 1, 'price' => 12.00]);

        $ace = Product::create([
            'sku'             => 'MED-ACE-500',
            'name'            => 'Ace 500mg',
            'slug'            => 'ace-500mg',
            'brand_id'        => $brand->id,
            'generic_id'      => $paracetamol->id,
            'product_form_id' => $tablet->id,
            'product_unit_id' => $strip->id,
            'pack_size'       => 10,
            'product_type'    => 4,
            'status'          => 0,
        ]);
        // Only has an inactive category (status = 0), so Ace must NOT be checked!
        $ace->categories()->attach([$inactiveCategory->id]);
        ProductPrice::create(['product_id' => $ace->id, 'warehouse_id' => 1, 'price' => 15.00]);

        // Soft-deleted product must not be counted or listed
        $deletedProduct = Product::create([
            'sku'        => 'MED-DEL-001',
            'name'       => 'Deleted Napa',
            'generic_id' => $paracetamol->id,
        ]);
        $deletedProduct->delete();

        // Product on a different generic
        Product::create([
            'sku'        => 'MED-AZI-500',
            'name'       => 'Zimax 500mg',
            'generic_id' => $azithromycin->id,
        ]);

        // 1. Index renders product count and modal trigger
        $this->actingAs($this->admin)
            ->get(route('admin.generics.index'))
            ->assertOk()
            ->assertSee('Paracetamol')
            ->assertSee('Show Products (2)')
            ->assertSee('Show Products (1)');

        // 2. AJAX show endpoint returns only Paracetamol's active/non-deleted products
        $showResponse = $this->actingAs($this->admin)
            ->getJson(route('admin.generics.show', $paracetamol->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'generic_id'   => $paracetamol->id,
                'generic_name' => 'Paracetamol',
                'total'        => 2,
            ])
            ->assertSee('Napa 500mg')
            ->assertSee('MED-NAPA-500')
            ->assertSee('Ace 500mg')
            ->assertSee('Beximco Pharma')
            ->assertSee('Strip of 10 Tablet')
            ->assertSee('FEVER &amp; PAIN', false)
            ->assertSee('Analgesics')
            ->assertDontSee('Hidden Category')
            ->assertDontSee('Deleted Napa')
            ->assertDontSee('Zimax 500mg');

        $modalHtml = (string) $showResponse->json('html');
        $this->assertSame([$childCategory->id], $showResponse->json('assigned_category_ids'));
        $this->assertSame([$napa->id], $showResponse->json('assigned_product_ids'));
        $this->assertStringContainsString('id="js-generic-select-all-products"', $modalHtml);
        $this->assertStringContainsString('name="product_ids[]"', $modalHtml);
        $this->assertMatchesRegularExpression('/<option value="' . $childCategory->id . '"\s+selected>/', $modalHtml);
        $this->assertDoesNotMatchRegularExpression('/<option value="' . $parentCategory->id . '"\s+selected>/', $modalHtml);
        $this->assertMatchesRegularExpression('/value="' . $napa->id . '"\s+checked/', $modalHtml);
        $this->assertDoesNotMatchRegularExpression('/value="' . $ace->id . '"\s+checked/', $modalHtml);

        // 3. In-modal keyword search filters products by SKU / Name
        $this->actingAs($this->admin)
            ->getJson(route('admin.generics.show', ['generic' => $paracetamol->id, 'keyword' => 'MED-ACE']), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson(['total' => 1])
            ->assertSee('Ace 500mg')
            ->assertDontSee('Napa 500mg');

        // 4. Unauthorized user cannot access generics products endpoint
        $unauthorized = User::create([
            'name'     => 'No Access',
            'email'    => 'no-access@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);

        $this->actingAs($unauthorized)
            ->getJson(route('admin.generics.show', $paracetamol->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertForbidden();
    }

    public function test_assign_categories_validates_inputs_and_inserts_all_category_product_pairs_without_duplicates(): void
    {
        $paracetamol = Generic::create(['name' => 'Paracetamol', 'status' => 'active']);
        $otherGeneric = Generic::create(['name' => 'Ibuprofen', 'status' => 'active']);

        $cat1 = Category::create(['name' => 'Fever', 'slug' => 'fever', 'status' => 1]);
        $cat2 = Category::create(['name' => 'Pain Relief', 'slug' => 'pain-relief', 'status' => 1]);
        $inactiveCat = Category::create(['name' => 'Inactive Cat', 'slug' => 'inactive-cat', 'status' => 0]);

        $p11 = Product::create(['sku' => 'P-11', 'name' => 'Prod 11', 'generic_id' => $paracetamol->id]);
        $p22 = Product::create(['sku' => 'P-22', 'name' => 'Prod 22', 'generic_id' => $paracetamol->id]);
        $p33 = Product::create(['sku' => 'P-33', 'name' => 'Prod 33', 'generic_id' => $paracetamol->id]);
        $p44 = Product::create(['sku' => 'P-44', 'name' => 'Prod 44', 'generic_id' => $paracetamol->id]);
        $otherProduct = Product::create(['sku' => 'P-99', 'name' => 'Other Prod', 'generic_id' => $otherGeneric->id]);

        // Pre-seed 1 existing pair (cat1 -> p11) to verify no duplicate row is inserted
        DB::table('category_product')->insert(['category_id' => $cat1->id, 'product_id' => $p11->id]);

        // 1. Missing category_id fails validation (422)
        $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'product_ids' => [$p11->id, $p22->id],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category_id']);

        // 2. Inactive category_id fails validation (422)
        $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$inactiveCat->id],
                'product_ids' => [$p11->id],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['category_id.0']);

        // 3. Missing product_ids or product belonging to another generic fails validation (422)
        $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id],
                'product_ids' => [$otherProduct->id],
            ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['product_ids.0']);

        // 4. Valid bulk assignment: categories [cat1, cat2] x products [p11, p22, p33, p44] = 8 pairs (7 new + 1 existing)
        $assignResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id, $cat2->id],
                'product_ids' => [$p11->id, $p22->id, $p33->id, $p44->id],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'status'         => true,
                'inserted_count' => 7,
            ])
            ->assertSee('Fever')
            ->assertSee('Pain Relief');

        $this->assertEqualsCanonicalizing(
            [$p11->id, $p22->id, $p33->id, $p44->id],
            $assignResponse->json('assigned_product_ids')
        );

        $this->assertSame(8, DB::table('category_product')->count());
        $this->assertSame(2, DB::table('category_generic')->where('generic_id', $paracetamol->id)->count());
        $this->assertEqualsCanonicalizing(
            [$cat1->id, $cat2->id],
            $paracetamol->fresh()->categories()->pluck('categories.id')->all()
        );
        $this->assertSame([$paracetamol->id], $cat1->generics()->pluck('generics.id')->all());

        foreach ([$cat1->id, $cat2->id] as $cid) {
            foreach ([$p11->id, $p22->id, $p33->id, $p44->id] as $pid) {
                $this->assertSame(
                    1,
                    DB::table('category_product')->where('category_id', $cid)->where('product_id', $pid)->count()
                );
            }
        }

        // 5. Re-submitting the exact same categories & products (even with duplicate IDs in payload) inserts 0 duplicates
        $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id, $cat1->id, $cat2->id],
                'product_ids' => [$p11->id, $p11->id, $p22->id, $p33->id, $p44->id],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'status'                 => true,
                'already_assigned'       => true,
                'inserted_count'         => 0,
                'generic_inserted_count' => 0,
                'skipped_count'          => 8,
            ]);

        $this->assertSame(8, DB::table('category_product')->count());
        $this->assertSame(2, DB::table('category_generic')->where('generic_id', $paracetamol->id)->count());

        // 6. Unchecking p33 and p44 deletes their active category_product rows while keeping category_generic [cat1, cat2]
        $uncheckSomeResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id, $cat2->id],
                'product_ids' => [$p11->id, $p22->id],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'status'         => true,
                'inserted_count' => 0,
                'deleted_count'  => 4,
            ]);

        $this->assertEqualsCanonicalizing([$p11->id, $p22->id], $uncheckSomeResponse->json('assigned_product_ids'));
        $this->assertSame(4, DB::table('category_product')->count());
        $this->assertSame(2, DB::table('category_generic')->where('generic_id', $paracetamol->id)->count());
        $this->assertSame(0, DB::table('category_product')->whereIn('product_id', [$p33->id, $p44->id])->count());

        // 7. Removing cat2 from Categories input deletes cat2 from both category_product and category_generic
        $removeCatResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id],
                'product_ids' => [$p11->id, $p22->id],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'status'                => true,
                'deleted_count'         => 2,
                'generic_deleted_count' => 1,
            ]);

        $this->assertSame([$cat1->id], $removeCatResponse->json('assigned_category_ids'));
        $this->assertSame(2, DB::table('category_product')->count());
        $this->assertSame(
            [$cat1->id],
            DB::table('category_generic')->where('generic_id', $paracetamol->id)->pluck('category_id')->map(fn ($id) => (int) $id)->all()
        );

        // 8. Unchecking ALL products (product_ids = []) removes all remaining active category links from both tables
        $uncheckAllResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [],
                'product_ids' => [],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJson([
                'status'                => true,
                'deleted_count'         => 2,
                'generic_deleted_count' => 1,
                'assigned_product_ids'  => [],
                'assigned_category_ids' => [],
            ]);

        $this->assertSame(0, DB::table('category_product')->count());
        $this->assertSame(0, DB::table('category_generic')->where('generic_id', $paracetamol->id)->count());
        $this->assertSame([], $uncheckAllResponse->json('assigned_product_ids'));

        // 9. Pagination links after POST assignCategories still point to GET admin.generics.show (not assign-categories)
        for ($i = 1; $i <= 15; $i++) {
            Product::create(['sku' => "P-EXTRA-{$i}", 'name' => "Extra {$i}", 'generic_id' => $paracetamol->id]);
        }

        $paginatedAssignResponse = $this->actingAs($this->admin)
            ->postJson(route('admin.generics.assign-categories', $paracetamol->id), [
                'category_id' => [$cat1->id],
                'product_ids' => [$p11->id],
            ], ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        $paginatedHtml = (string) $paginatedAssignResponse->json('html');
        $this->assertStringContainsString(route('admin.generics.show', $paracetamol->id) . '?page=2', $paginatedHtml);
        $this->assertStringNotContainsString('assign-categories?page=', $paginatedHtml);

        $this->actingAs($this->admin)
            ->getJson(route('admin.generics.show', $paracetamol->id) . '?page=2', ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk();

        // 10. Deleting a generic detaches its rows in category_generic
        $this->admin->givePermissionTo('generics-delete');
        $this->actingAs($this->admin)
            ->delete(route('admin.generics.destroy', $paracetamol->id))
            ->assertRedirect();

        $this->assertSame(0, DB::table('category_generic')->where('generic_id', $paracetamol->id)->count());

        // 11. Staff user with generics-list only (no edit permissions) is forbidden (403)
        $readOnlyUser = User::create([
            'name'     => 'Read Only',
            'email'    => 'readonly@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $readOnlyUser->givePermissionTo('generics-list');

        $this->actingAs($readOnlyUser)
            ->postJson(route('admin.generics.assign-categories', $otherGeneric->id), [
                'category_id' => [$cat1->id],
                'product_ids' => [$otherProduct->id],
            ])
            ->assertForbidden();
    }
}
