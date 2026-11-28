<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Brand;
use App\Models\File;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ActivityLogBrandTest extends TestCase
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

        foreach (['brands-list', 'brands-create', 'brands-edit', 'brands-delete'] as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->admin = User::create([
            'name'     => 'Brand Audit Admin',
            'email'    => 'brand-audit@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->admin->assignRole('SuperAdmin');
        $this->admin->givePermissionTo(['brands-list', 'brands-create', 'brands-edit', 'brands-delete']);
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
            $table->json('feature_for')->nullable();
            $table->integer('showing_order_sa')->nullable();
            $table->integer('showing_order_eur')->nullable();
            $table->string('code')->nullable();
            $table->string('brand_name');
            $table->string('slug');
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->string('banner_app')->nullable();
            $table->string('eu_banner')->nullable();
            $table->string('eu_banner_app')->nullable();
            $table->text('logo_description')->nullable();
            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('product_name')->nullable();
            $table->integer('status')->default(1);
            $table->integer('status_2')->default(0);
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

    public function test_brand_create_update_status_changes_and_delete_are_logged_on_logs_db(): void
    {
        $this->actingAs($this->admin);

        // 1. Create brand
        $this->post(route('admin.brands.store'), [
            'brand_name'        => 'CeraVe',
            'slug'              => 'cerave',
            'code'              => 'CRV-01',
            'feature_for'       => [1, 2],
            'showing_order_sa'  => 1,
            'showing_order_eur' => 2,
            'logo_description'  => 'Dermatologist developed skincare',
            'meta_title'        => 'CeraVe Official',
        ])->assertRedirect(route('admin.brands.index'));

        $brand = Brand::firstOrFail();

        $createdLog = ActivityLog::where('log_name', 'brand')->where('event', 'created')->firstOrFail();
        $this->assertSame(Brand::class, $createdLog->subject_type);
        $this->assertEquals($brand->id, $createdLog->subject_id);
        $this->assertEquals($this->admin->id, $createdLog->causer_id);
        $this->assertSame('CeraVe', $createdLog->newValues()['brand_name']);
        $this->assertSame('cerave', $createdLog->newValues()['slug']);
        $this->assertNotEmpty($createdLog->batch_uuid);

        // 2. Update brand (only dirty fields appear in diff)
        $this->patch(route('admin.brands.update', $brand->id), [
            'brand_name'        => 'CeraVe Global',
            'slug'              => 'cerave-global',
            'code'              => 'CRV-01',
            'feature_for'       => [1, 2],
            'showing_order_sa'  => 1,
            'showing_order_eur' => 2,
            'logo_description'  => 'Dermatologist developed skincare',
            'meta_title'        => 'CeraVe Official',
        ])->assertRedirect(route('admin.brands.index'));

        $updatedLog = ActivityLog::where('log_name', 'brand')->where('event', 'updated')->firstOrFail();
        $this->assertSame([
            'brand_name' => 'CeraVe',
            'slug'       => 'cerave',
        ], $updatedLog->oldValues());
        $this->assertSame([
            'brand_name' => 'CeraVe Global',
            'slug'       => 'cerave-global',
        ], $updatedLog->newValues());
        $this->assertArrayNotHasKey('code', $updatedLog->newValues());

        // 3. No-op update does not create a redundant updated log
        $this->patch(route('admin.brands.update', $brand->id), [
            'brand_name'        => 'CeraVe Global',
            'slug'              => 'cerave-global',
            'code'              => 'CRV-01',
            'feature_for'       => [1, 2],
            'showing_order_sa'  => 1,
            'showing_order_eur' => 2,
            'logo_description'  => 'Dermatologist developed skincare',
            'meta_title'        => 'CeraVe Official',
        ])->assertRedirect(route('admin.brands.index'));

        $this->assertSame(1, ActivityLog::where('log_name', 'brand')->where('event', 'updated')->count());

        // 4. Unpublish & Publish (Savers Pharma status) + PublishForEurasia & UnPublishForEurasia (status_2) + activeInactive
        $this->get(route('admin.brand.unpublish', $brand->id))->assertRedirect();
        $unpublishLog = ActivityLog::where('log_name', 'brand')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 1], $unpublishLog->oldValues());
        $this->assertSame(['status' => 0], $unpublishLog->newValues());
        $this->assertStringContainsString('Savers Pharma status changed to Unpublished', $unpublishLog->description);

        $this->get(route('admin.brand.publish', $brand->id))->assertRedirect();
        $publishLog = ActivityLog::where('log_name', 'brand')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 0], $publishLog->oldValues());
        $this->assertSame(['status' => 1], $publishLog->newValues());
        $this->assertStringContainsString('Savers Pharma status changed to Published', $publishLog->description);

        $this->get(route('admin.brand.publish.eurasia', $brand->id))->assertRedirect();
        $eurPublishLog = ActivityLog::where('log_name', 'brand')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 0], $eurPublishLog->oldValues());
        $this->assertSame(['status_2' => 1], $eurPublishLog->newValues());
        $this->assertStringContainsString('Eurasia status changed to Published', $eurPublishLog->description);

        $this->get(route('admin.brand.unpublish.eurasia', $brand->id))->assertRedirect();
        $eurUnpublishLog = ActivityLog::where('log_name', 'brand')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status_2' => 1], $eurUnpublishLog->oldValues());
        $this->assertSame(['status_2' => 0], $eurUnpublishLog->newValues());
        $this->assertStringContainsString('Eurasia status changed to Unpublished', $eurUnpublishLog->description);

        $this->post(route('admin.brand.status'), [
            'brand_id' => $brand->id,
            'status'   => 0,
        ])->assertRedirect();
        $activeInactiveLog = ActivityLog::where('log_name', 'brand')->where('event', 'status_changed')->latest('id')->firstOrFail();
        $this->assertSame(['status' => 1], $activeInactiveLog->oldValues());
        $this->assertSame(['status' => 0], $activeInactiveLog->newValues());

        // 5. Blocked delete when brand has attached products should NOT record a deleted log
        $product = Product::create([
            'brand_id'     => $brand->id,
            'product_name' => 'CeraVe Cleanser',
        ]);

        $this->delete(route('admin.brands.destroy', $brand->id))->assertRedirect();
        $this->assertSame(0, ActivityLog::where('log_name', 'brand')->where('event', 'deleted')->count());

        // 6. Once products are reassigned, brand delete succeeds and records snapshot (including S3 file key)
        Storage::fake('s3');
        File::create([
            'entity_type'  => Brand::class,
            'entity_id'    => $brand->id,
            'entity_field' => 'logo',
            'file_format'  => 'logo',
            's3_key'       => 'public/brands/' . $brand->id . '/logo/cerave.png',
            'disk'         => 's3',
        ]);
        $product->update(['brand_id' => null]);

        $this->delete(route('admin.brands.destroy', $brand->id))->assertRedirect();

        $deletedLog = ActivityLog::where('log_name', 'brand')->where('event', 'deleted')->firstOrFail();
        $this->assertSame('CeraVe Global', $deletedLog->oldValues()['brand_name']);
        $this->assertSame('public/brands/' . $brand->id . '/logo/cerave.png', $deletedLog->oldValues()['logo']);
        $this->assertSame('Brand Audit Admin', $deletedLog->causer->name);
    }

    public function test_brand_uploads_all_banner_variants_at_original_resolution_and_renders_forms(): void
    {
        Storage::fake('s3');
        $this->actingAs($this->admin);

        $logo = \Illuminate\Http\UploadedFile::fake()->image('logo.png', 512, 512);
        $banner = \Illuminate\Http\UploadedFile::fake()->image('savers-web.jpg', 1920, 620);
        $bannerApp = \Illuminate\Http\UploadedFile::fake()->image('savers-app.png', 1080, 540);
        $euBanner = \Illuminate\Http\UploadedFile::fake()->image('eu-web.jpg', 1800, 500);
        $euBannerApp = \Illuminate\Http\UploadedFile::fake()->image('eu-app.png', 900, 450);

        $this->post(route('admin.brands.store'), [
            'brand_name'    => 'La Roche-Posay',
            'slug'          => 'la-roche-posay',
            'logo'          => $logo,
            'banner'        => $banner,
            'banner_app'    => $bannerApp,
            'eu_banner'     => $euBanner,
            'eu_banner_app' => $euBannerApp,
        ])->assertRedirect(route('admin.brands.index'));

        $brand = Brand::where('slug', 'la-roche-posay')->firstOrFail();

        $expectedDimensions = [
            'logo'          => [512, 512],
            'banner'        => [1920, 620],
            'banner_app'    => [1080, 540],
            'eu_banner'     => [1800, 500],
            'eu_banner_app' => [900, 450],
        ];

        foreach ($expectedDimensions as $field => [$expectedW, $expectedH]) {
            $fileRecord = File::where('entity_type', Brand::class)
                ->where('entity_id', $brand->id)
                ->where('entity_field', $field)
                ->first();

            $this->assertNotNull($fileRecord, "Expected S3 file record for [{$field}]");
            $this->assertNull($fileRecord->file_format);
            Storage::disk('s3')->assertExists($fileRecord->s3_key);

            $storedBytes = Storage::disk('s3')->get($fileRecord->s3_key);
            $imageSize = getimagesizefromstring($storedBytes);
            $this->assertSame($expectedW, $imageSize[0], "Width mismatch for [{$field}]");
            $this->assertSame($expectedH, $imageSize[1], "Height mismatch for [{$field}]");
        }

        // Verify edit modal AJAX HTML renders all 5 inputs and previews without errors
        $editResponse = $this->getJson(route('admin.brands.edit', 'brandId') . '?id=' . $brand->id, [
            'X-Requested-With' => 'XMLHttpRequest',
        ]);
        $editResponse->assertOk();
        $html = $editResponse->json('html');
        $this->assertStringContainsString('name="banner_app"', $html);
        $this->assertStringContainsString('name="eu_banner"', $html);
        $this->assertStringContainsString('name="eu_banner_app"', $html);
        $this->assertStringContainsString('Banner Photo (Savers Pharma) App', $html);
        $this->assertStringContainsString('Banner Photo (Eurasia)', $html);
        $this->assertStringContainsString('Banner Photo (Eurasia) App', $html);
    }
}
