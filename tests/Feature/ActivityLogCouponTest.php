<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Coupon;
use App\Models\User;
use App\Services\ActivityLog\RecordActivityLog;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Activitylog\Facades\LogBatch;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class ActivityLogCouponTest extends TestCase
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
            'database.default'                    => 'activity_test_main',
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
            'activitylog.enabled'                 => true,
            'activitylog.database_connection'     => 'activity_test_logs',
            'activitylog.fail_silently'           => false,
        ]);

        $this->buildMainSchema();

        $logsMigration = require database_path('migrations/2026_11_14_000001_ensure_activity_log_table_on_logs_db.php');
        $logsMigration->up();

        Role::create(['name' => 'SuperAdmin', 'guard_name' => 'web']);

        $permMigration = require database_path('migrations/2026_11_14_000002_seed_activity_log_permissions.php');
        $permMigration->up();

        foreach (['coupon-list', 'coupon-create', 'coupon-edit', 'coupon-delete', 'pos-create'] as $perm) {
            Permission::findOrCreate($perm, 'web');
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->admin = User::create([
            'name'     => 'Audit Admin',
            'email'    => 'audit@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $this->admin->assignRole('SuperAdmin');
        $this->admin->givePermissionTo(['coupon-list', 'coupon-create', 'coupon-edit', 'coupon-delete', 'pos-create']);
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

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('web_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->string('coupon_code');
            $table->date('start_date');
            $table->date('expired_date');
            $table->string('coupon_type');
            $table->decimal('value', 15, 2)->nullable();
            $table->integer('max_amount_use')->nullable();
            $table->integer('max_use')->default(1);
            $table->integer('number_of_time_used')->default(0);
            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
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

    public function test_coupon_create_update_status_change_and_delete_are_logged_on_logs_db(): void
    {
        $this->actingAs($this->admin);

        // 1. Create coupon
        $this->post(route('admin.coupon.store'), [
            'web_id'              => 2,
            'cupon_number'        => 'EUR50',
            'start_date'          => '2026-11-01',
            'expired_date'        => '2026-12-31',
            'coupon_type'         => 'flate',
            'value'               => 50,
            'max_use'             => 10,
            'max_amount_use'      => 200,
            'number_of_time_used' => 0,
        ])->assertRedirect(route('admin.coupon.index'));

        $coupon = Coupon::firstOrFail();

        $createdLog = ActivityLog::where('log_name', 'coupon')->where('event', 'created')->firstOrFail();
        $this->assertSame(Coupon::class, $createdLog->subject_type);
        $this->assertEquals($coupon->id, $createdLog->subject_id);
        $this->assertEquals($this->admin->id, $createdLog->causer_id);
        $this->assertSame('EUR50', $createdLog->newValues()['coupon_code']);
        $this->assertNotEmpty($createdLog->batch_uuid);

        // 2. Update coupon (only dirty fields should appear in diff)
        $this->put(route('admin.coupon.update', $coupon->id), [
            'web_id'              => 2,
            'cupon_number'        => 'EUR75',
            'start_date'          => '2026-11-01',
            'expired_date'        => '2026-12-31',
            'coupon_type'         => 'flate',
            'value'               => 75,
            'max_use'             => 10,
            'max_amount_use'      => 200,
            'number_of_time_used' => 0,
        ])->assertRedirect(route('admin.coupon.index'));

        $updatedLog = ActivityLog::where('log_name', 'coupon')->where('event', 'updated')->firstOrFail();
        $this->assertSame(['coupon_code' => 'EUR50', 'value' => 50], [
            'coupon_code' => $updatedLog->oldValues()['coupon_code'],
            'value'       => (int) $updatedLog->oldValues()['value'],
        ]);
        $this->assertSame(['coupon_code' => 'EUR75', 'value' => 75], [
            'coupon_code' => $updatedLog->newValues()['coupon_code'],
            'value'       => (int) $updatedLog->newValues()['value'],
        ]);
        $this->assertArrayNotHasKey('max_use', $updatedLog->newValues());

        // 3. Status toggle (Active -> Inactive)
        $this->get(route('admin.coupon.status', $coupon->id))
            ->assertRedirect(route('admin.coupon.index'));

        $statusLog = ActivityLog::where('log_name', 'coupon')->where('event', 'status_changed')->firstOrFail();
        $this->assertSame(['status' => 1], $statusLog->oldValues());
        $this->assertSame(['status' => 0], $statusLog->newValues());
        $this->assertStringContainsString('Inactive', $statusLog->description);

        // 4. Delete coupon (soft-delete preserves snapshot & cross-DB subject resolution)
        $this->delete(route('admin.coupon.destroy', $coupon->id))
            ->assertRedirect();

        $deletedLog = ActivityLog::where('log_name', 'coupon')->where('event', 'deleted')->firstOrFail();
        $this->assertSame('EUR75', $deletedLog->oldValues()['coupon_code']);
        $this->assertNotNull($deletedLog->subject);
        $this->assertSame('Audit Admin', $deletedLog->causer->name);
    }

    public function test_pos_check_coupon_records_custom_coupon_applied_event(): void
    {
        $this->actingAs($this->admin);

        $coupon = Coupon::create([
            'coupon_code'         => 'POS10',
            'start_date'          => date('Y-m-d', strtotime('-1 day')),
            'expired_date'        => date('Y-m-d', strtotime('+5 days')),
            'coupon_type'         => 'percentage',
            'value'               => 10,
            'max_use'             => 5,
            'number_of_time_used' => 0,
            'status'              => 1,
        ]);

        $this->getJson(route('admin.pos.check_coupon', [
            'coupon_code' => 'POS10',
            'amount'      => 500,
        ]))
            ->assertOk()
            ->assertJson(['status' => true, 'discount' => 50]);

        $appliedLog = ActivityLog::where('log_name', 'coupon')->where('event', 'coupon_applied')->firstOrFail();
        $this->assertEquals($coupon->id, $appliedLog->subject_id);
        $this->assertEquals(50, $appliedLog->extraValues()['discount']);
        $this->assertEquals(500, $appliedLog->extraValues()['order_amount']);
    }

    public function test_invokable_service_redacts_secrets_and_admin_controllers_render_across_databases(): void
    {
        $this->actingAs($this->admin);

        LogBatch::withinBatch(function () {
            app(RecordActivityLog::class)(
                event: 'credentials_updated',
                description: 'Updated API credentials',
                logName: 'security',
                old: ['api_key' => 'old-key', 'password' => 'plain-old'],
                attributes: ['api_key' => 'new-key', 'password' => 'plain-new', 'label' => 'Primary'],
            );

            record_activity(
                event: 'cache_flushed',
                description: 'Flushed credentials cache',
                logName: 'security',
            );
        });

        $log = ActivityLog::where('event', 'credentials_updated')->firstOrFail();
        $this->assertSame('[REDACTED]', $log->oldValues()['password']);
        $this->assertSame('[REDACTED]', $log->newValues()['api_key']);
        $this->assertSame('Primary', $log->newValues()['label']);

        // Invokable index controller
        $this->get(route('admin.activity-logs.index', ['log_name' => 'security']))
            ->assertOk()
            ->assertSee('Updated API credentials')
            ->assertSee('Audit Admin');

        // Invokable AJAX show controller (includes related batch entry)
        $this->getJson(route('admin.activity-logs.show', $log->id), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertOk()
            ->assertJsonStructure(['html'])
            ->assertSee('[REDACTED]')
            ->assertSee('Flushed credentials cache');

        // Unprivileged user is forbidden from viewing activity logs
        $regularUser = User::create([
            'name'     => 'Staff User',
            'email'    => 'staff@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);

        $this->actingAs($regularUser)
            ->get(route('admin.activity-logs.index'))
            ->assertForbidden();
    }

    public function test_superadmin_can_clean_activity_logs_by_retention_or_all_and_non_superadmin_is_forbidden(): void
    {
        $this->actingAs($this->admin);

        // Seed 1 old log (120 days ago) and 1 recent log (today)
        $oldLog = record_activity(event: 'created', description: 'Old brand log', logName: 'brand');
        ActivityLog::whereKey($oldLog->id)->update(['created_at' => now()->subDays(120)]);

        $recentLog = record_activity(event: 'created', description: 'Recent coupon log', logName: 'coupon');

        // 1. Clean logs older than 90 days -> hard-deletes oldLog, keeps recentLog without polluting activity_log
        $this->delete(route('admin.activity-logs.clean'), [
            'retention' => '90',
        ])->assertRedirect(route('admin.activity-logs.index'));

        $this->assertNull(ActivityLog::find($oldLog->id));
        $this->assertNotNull(ActivityLog::find($recentLog->id));
        $this->assertSame(1, ActivityLog::count());

        // 2. Delete All requires explicit confirmation checkbox
        $this->from(route('admin.activity-logs.index'))
            ->delete(route('admin.activity-logs.clean'), [
                'retention' => 'all',
            ])
            ->assertRedirect(route('admin.activity-logs.index'))
            ->assertSessionHasErrors(['confirm_delete_all']);

        // 3. Module-scoped Delete All hard-deletes only that module's rows
        $brandLog = record_activity(event: 'created', description: 'Recent brand log', logName: 'brand');
        $this->delete(route('admin.activity-logs.clean'), [
            'retention'          => 'all',
            'log_name'           => 'brand',
            'confirm_delete_all' => '1',
        ])->assertRedirect(route('admin.activity-logs.index'));

        $this->assertNull(ActivityLog::find($brandLog->id));
        $this->assertNotNull(ActivityLog::find($recentLog->id));

        // 4. Unfiltered Delete All hard-truncates the table leaving 0 rows in database
        $this->delete(route('admin.activity-logs.clean'), [
            'retention'          => 'all',
            'confirm_delete_all' => '1',
        ])->assertRedirect(route('admin.activity-logs.index'));

        $this->assertSame(0, ActivityLog::count());

        // 4. Staff user with activity-log-list (but not SuperAdmin) cannot clean logs
        $viewer = User::create([
            'name'     => 'Viewer Staff',
            'email'    => 'viewer@example.com',
            'password' => bcrypt('secret'),
            'status'   => 1,
        ]);
        $viewer->givePermissionTo('activity-log-list');

        $this->actingAs($viewer)
            ->delete(route('admin.activity-logs.clean'), [
                'retention' => '90',
            ])
            ->assertForbidden();
    }
}
