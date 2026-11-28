<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\File;
use App\Models\PromoCategory;
use App\Models\SliderCategory;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ActivityLogCategoryTest extends TestCase
{
    private User $admin;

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

        foreach (['categories-list', 'categories-create', 'categories-edit', 'categories-delete'] as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->admin = User::create([
            'name'     => 'Category Audit Admin',
            'email'    => 'category-audit@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->admin->assignRole('SuperAdmin');
        $this->admin->givePermissionTo(['categories-list', 'categories-create', 'categories-edit', 'categories-delete']);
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

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('web_id')->default(1);
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('slug');
            $table->string('cover_photo')->nullable();
            $table->text('cover_photo_description')->nullable();
            $table->string('banner_photo')->nullable();
            $table->text('banner_photo_description')->nullable();
            $table->string('special_category_image')->nullable();
            $table->integer('top_menu')->nullable();
            $table->integer('top_menu_2')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->integer('special')->nullable()->default(0);
            $table->integer('home_view')->nullable()->default(0);
            $table->integer('home_view_2')->nullable()->default(0);
            $table->integer('showing_order')->default(0);
            $table->integer('showing_order_2')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('slider_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('web_id')->default(1);
            $table->unsignedBigInteger('category_id');
            $table->string('image')->nullable();
            $table->string('app_image')->nullable();
            $table->string('url')->nullable();
            $table->integer('status')->default(1);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        Schema::create('promo_categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('web_id')->default(1);
            $table->unsignedBigInteger('category_id');
            $table->string('image')->nullable();
            $table->string('url')->nullable();
            $table->integer('position_in_row')->default(1);
            $table->integer('position_in_column')->default(1);
            $table->integer('status')->default(1);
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

    public function test_category_crud_publish_special_and_home_order_actions_are_logged(): void
    {
        $this->actingAs($this->admin);
        Storage::fake('s3');

        // 1. Create category
        $this->post(route('admin.categories.store'), [
            'web_id'             => 1,
            'code'               => 'CAT-01',
            'name'               => 'Skincare',
            'slug'               => 'skincare',
            'home_view'          => '1',
            'home_view_2'        => '0',
            'home_view_category' => 1,
            'meta_title'         => 'Skincare Title',
            'meta_keyword'       => 'skincare',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::firstOrFail();

        $createdLog = ActivityLog::where('log_name', 'category')->where('event', 'created')->firstOrFail();
        $this->assertSame(Category::class, $createdLog->subject_type);
        $this->assertEquals($category->id, $createdLog->subject_id);
        $this->assertSame('Skincare', $createdLog->newValues()['name']);

        // 2. Update category (only dirty fields logged; existing status & status_2 preserved)
        $category->update(['status' => 0, 'status_2' => 1]);

        $this->put(route('admin.categories.update', $category->id), [
            'web_id'             => 1,
            'code'               => 'CAT-01',
            'name'               => 'Skincare & Sun',
            'slug'               => 'skincare-sun',
            'home_view'          => '1',
            'home_view_2'        => '0',
            'home_view_category' => 1,
            'meta_title'         => 'Skincare Title',
            'meta_keyword'       => 'skincare',
        ])->assertRedirect(route('admin.categories.index'));

        $category->refresh();
        $this->assertSame(0, (int) $category->status);
        $this->assertSame(1, (int) $category->status_2);

        $updatedLog = ActivityLog::where('log_name', 'category')->where('event', 'updated')->firstOrFail();
        $this->assertSame(['name' => 'Skincare', 'slug' => 'skincare'], $updatedLog->oldValues());
        $this->assertSame(['name' => 'Skincare & Sun', 'slug' => 'skincare-sun'], $updatedLog->newValues());
        $this->assertArrayNotHasKey('code', $updatedLog->newValues());
        $this->assertArrayNotHasKey('status', $updatedLog->newValues());
        $this->assertArrayNotHasKey('status_2', $updatedLog->newValues());

        // Reset initial statuses for subsequent publish/unpublish checks
        $category->update(['status' => 1, 'status_2' => 0]);

        // 3. Publish / UnPublish (Savers Pharma & Eurasia) + status toggle
        $this->get(route('admin.category.unpublish', $category->id))->assertRedirect();
        $unpublishLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 1], $unpublishLog->oldValues());
        $this->assertSame(['status' => 0], $unpublishLog->newValues());
        $this->assertStringContainsString('Savers Pharma status changed to Unpublished', $unpublishLog->description);

        $this->get(route('admin.category.publish', $category->id))->assertRedirect();
        $publishLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertStringContainsString('Savers Pharma status changed to Published', $publishLog->description);

        $this->get(route('admin.category.publish.eurasia', $category->id))->assertRedirect();
        $eurPublishLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 0], $eurPublishLog->oldValues());
        $this->assertSame(['status_2' => 1], $eurPublishLog->newValues());
        $this->assertStringContainsString('Eurasia status changed to Published', $eurPublishLog->description);

        $this->get(route('admin.category.unpublish.eurasia', $category->id))->assertRedirect();
        $eurUnpublishLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 1], $eurUnpublishLog->oldValues());
        $this->assertSame(['status_2' => 0], $eurUnpublishLog->newValues());

        $this->get(route('admin.category.status', $category->id))->assertRedirect(route('admin.categories.index'));
        $toggleLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 1], $toggleLog->oldValues());
        $this->assertSame(['status' => 0], $toggleLog->newValues());

        // 4. Special & Home updates + Home order swap
        $this->getJson(route('admin.category.special_edit', 'specialId') . '?id=' . $category->id, ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['html'])
            ->assertSee('edit_special_web_id');

        $this->put(route('admin.category.special_update', $category->id), [
            'web_id'         => 2,
            'name'           => 'Featured Skincare',
            'special_status' => 1,
        ])->assertRedirect(route('admin.category.special'));

        $this->assertEquals(2, $category->fresh()->web_id);

        $specialLog = ActivityLog::where('log_name', 'category')->where('event', 'updated')->latest('id')->firstOrFail();
        $this->assertStringContainsString('Special Category [Featured Skincare] (Eurasia) was updated', $specialLog->description);
        $this->assertEquals(1, $specialLog->oldValues()['web_id']);
        $this->assertEquals(2, $specialLog->newValues()['web_id']);

        $this->post(route('admin.category.special.status'), [
            'special_id' => $category->id,
            'status'     => 0,
        ])->assertRedirect();
        $specialStatusLog = ActivityLog::where('log_name', 'category')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertStringContainsString('Special Category [Featured Skincare] (Eurasia) status changed to Inactive', $specialStatusLog->description);

        $this->put(route('admin.category.home_update', $category->id), [
            'name'        => 'Home Skincare',
            'home_status' => 1,
        ])->assertRedirect(route('admin.category.home'));

        $secondCategory = Category::create([
            'web_id'        => 1,
            'name'          => 'Haircare',
            'slug'          => 'haircare',
            'home_view'     => 1,
            'showing_order' => 2,
            'status'        => 1,
        ]);

        $this->postJson(route('admin.category.topMenuOrderUpdate'), [
            'id'   => $secondCategory->id,
            'from' => 'home',
            'type' => 'up',
        ])->assertOk()->assertJson(['success' => true]);

        $orderLog = ActivityLog::where('log_name', 'category')->where('event', 'order_updated')->firstOrFail();
        $this->assertSame(['showing_order' => 2], $orderLog->oldValues());
        $this->assertSame(['showing_order' => 1], $orderLog->newValues());
        $this->assertEquals($category->id, $orderLog->extraValues()['swapped_with_id']);

        // 5. Blocked delete when subcategory exists vs successful delete with S3 file snapshot
        $subCategory = Category::create([
            'web_id'    => 1,
            'name'      => 'Sunscreen',
            'slug'      => 'sunscreen',
            'parent_id' => $category->id,
            'status'    => 1,
        ]);

        $this->delete(route('admin.categories.destroy', $category->id))->assertRedirect();
        $this->assertSame(0, ActivityLog::where('log_name', 'category')->where('event', 'deleted')->count());

        File::create([
            'entity_type'  => Category::class,
            'entity_id'    => $category->id,
            'entity_field' => 'cover_photo',
            'file_format'  => 'cover_photo',
            's3_key'       => 'public/categories/' . $category->id . '/cover/skincare.png',
            'disk'         => 's3',
        ]);
        $subCategory->forceDelete();

        $this->delete(route('admin.categories.destroy', $category->id))->assertRedirect();
        $deletedLog = ActivityLog::where('log_name', 'category')->where('event', 'deleted')->firstOrFail();
        $this->assertSame('Home Skincare', $deletedLog->oldValues()['name']);
        $this->assertSame('public/categories/' . $category->id . '/cover/skincare.png', $deletedLog->oldValues()['cover_photo']);
    }

    public function test_slider_and_promo_category_actions_are_logged(): void
    {
        $this->actingAs($this->admin);
        Storage::fake('s3');

        $category = Category::create([
            'web_id' => 1,
            'name'   => 'Dermacare',
            'slug'   => 'dermacare',
            'status' => 1,
        ]);

        // Slider Category lifecycle
        $this->post(route('admin.category.slider_store'), [
            'web_id'      => 1,
            'category_id' => $category->id,
            'url'         => 'category/dermacare',
            'status'      => 1,
        ])->assertRedirect();

        $slider = SliderCategory::firstOrFail();
        $sliderCreated = ActivityLog::where('subject_type', SliderCategory::class)->where('event', 'created')->firstOrFail();
        $this->assertStringContainsString('Dermacare', $sliderCreated->description);

        $this->put(route('admin.category.slider_update', $slider->id), [
            'web_id'      => 2,
            'category_id' => $category->id,
            'url'         => 'category/dermacare-eur',
            'status'      => 1,
        ])->assertRedirect();

        $sliderUpdated = ActivityLog::where('subject_type', SliderCategory::class)->where('event', 'updated')->firstOrFail();
        $this->assertSame('category/dermacare-eur', $sliderUpdated->newValues()['url']);

        $this->get(route('admin.category.slider_unpublish', $slider->id))->assertRedirect();
        $this->get(route('admin.category.slider_publish', $slider->id))->assertRedirect();
        $this->assertSame(2, ActivityLog::where('subject_type', SliderCategory::class)->where('event', 'status_changed')->count());

        $this->get(route('admin.category.slider_delete', $slider->id))->assertRedirect();
        $this->assertSame(1, ActivityLog::where('subject_type', SliderCategory::class)->where('event', 'deleted')->count());

        // Promo Category lifecycle (with web_id)
        $this->post(route('admin.category.promo_store'), [
            'web_id'      => 1,
            'category_id' => $category->id,
            'url'         => 'https://example.com/dermacare',
            'status'      => 1,
        ])->assertRedirect();

        $promo = PromoCategory::firstOrFail();
        $this->assertEquals(1, $promo->web_id);

        $promoCreated = ActivityLog::where('subject_type', PromoCategory::class)->where('event', 'created')->firstOrFail();
        $this->assertStringContainsString('Dermacare - Savers Pharma', $promoCreated->description);
        $this->assertEquals(1, $promoCreated->newValues()['web_id']);

        $this->getJson(route('admin.category.promo_edit', $promo->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['html'])
            ->assertSee('edit_web_id');

        $this->put(route('admin.category.promo_update', $promo->id), [
            'web_id'      => 2,
            'category_id' => $category->id,
            'url'         => 'https://example.com/dermacare-sale',
            'status'      => 1,
        ])->assertRedirect();

        $this->assertEquals(2, $promo->fresh()->web_id);

        $promoUpdated = ActivityLog::where('subject_type', PromoCategory::class)->where('event', 'updated')->firstOrFail();
        $this->assertStringContainsString('Dermacare - Eurasia', $promoUpdated->description);
        $this->assertEquals(1, $promoUpdated->oldValues()['web_id']);
        $this->assertEquals(2, $promoUpdated->newValues()['web_id']);
        $this->assertSame('https://example.com/dermacare-sale', $promoUpdated->newValues()['url']);

        $this->get(route('admin.category.promo_unpublish', $promo->id))->assertRedirect();
        $this->get(route('admin.category.promo_publish', $promo->id))->assertRedirect();
        $this->assertSame(2, ActivityLog::where('subject_type', PromoCategory::class)->where('event', 'status_changed')->count());

        $this->get(route('admin.category.promo_delete', $promo->id))->assertRedirect();
        $promoDeleted = ActivityLog::where('subject_type', PromoCategory::class)->where('event', 'deleted')->firstOrFail();
        $this->assertEquals(2, $promoDeleted->oldValues()['web_id']);
    }
}
