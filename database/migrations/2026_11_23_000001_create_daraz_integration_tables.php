<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const PERMISSIONS = [
        'daraz-view',
        'daraz-manage',
    ];

    public function up(): void
    {
        if (!Schema::hasTable('daraz_accounts')) {
            Schema::create('daraz_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('name', 120)->default('Daraz Bangladesh');
                $table->string('country_code', 10)->default('bd');
                $table->string('gateway_url', 255)->default('https://api.daraz.bd/rest');
                $table->string('app_key', 120)->nullable();
                $table->text('app_secret')->nullable();
                $table->text('access_token')->nullable();
                $table->text('refresh_token')->nullable();
                $table->timestamp('token_expires_at')->nullable();
                $table->timestamp('refresh_expires_at')->nullable();
                $table->string('seller_id', 100)->nullable();
                $table->string('azan_api_base_url', 255)->default('https://api.azanwholesale.com');
                $table->string('azan_app_id', 120)->nullable();
                $table->text('azan_secret_key')->nullable();
                $table->unsignedBigInteger('reseller_store_id')->nullable()->index();
                $table->decimal('price_percentage', 6, 2)->default(0.00);
                $table->unsignedInteger('default_category_id')->nullable();
                $table->decimal('default_package_weight', 8, 2)->default(0.50);
                $table->decimal('default_package_length', 8, 2)->default(15.00);
                $table->decimal('default_package_width', 8, 2)->default(10.00);
                $table->decimal('default_package_height', 8, 2)->default(10.00);
                $table->boolean('auto_sync_stock')->default(true);
                $table->boolean('auto_sync_price')->default(true);
                $table->boolean('auto_sync_orders')->default(true);
                $table->boolean('is_active')->default(false);
                $table->timestamp('last_order_synced_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('daraz_category_mappings')) {
            Schema::create('daraz_category_mappings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('daraz_account_id')->index();
                $table->unsignedBigInteger('local_category_id')->index();
                $table->unsignedBigInteger('daraz_category_id');
                $table->string('daraz_category_name', 255)->nullable();
                $table->json('default_attributes')->nullable();
                $table->timestamps();

                $table->unique(['daraz_account_id', 'local_category_id'], 'daraz_cat_map_acct_local_uniq');
            });
        }

        if (!Schema::hasTable('daraz_product_mappings')) {
            Schema::create('daraz_product_mappings', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('daraz_account_id')->index();
                $table->unsignedBigInteger('product_id')->index();
                $table->string('seller_sku', 120)->index();
                $table->string('daraz_item_id', 80)->nullable()->index();
                $table->string('daraz_sku_id', 80)->nullable()->index();
                $table->string('daraz_shop_sku', 120)->nullable();
                $table->decimal('last_synced_mrp', 12, 2)->nullable();
                $table->decimal('last_synced_sell_price', 12, 2)->nullable();
                $table->integer('last_synced_stock')->nullable();
                $table->string('sync_status', 30)->default('pending')->index();
                $table->text('last_error')->nullable();
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamps();

                $table->unique(['daraz_account_id', 'product_id'], 'daraz_prod_map_acct_prod_uniq');
            });
        }

        if (!Schema::hasTable('daraz_order_syncs')) {
            Schema::create('daraz_order_syncs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('daraz_account_id')->index();
                $table->string('daraz_order_id', 80)->unique();
                $table->string('daraz_order_number', 80)->nullable();
                $table->string('daraz_status', 40)->nullable();
                $table->unsignedBigInteger('local_order_id')->nullable()->index();
                $table->decimal('daraz_total_amount', 12, 2)->default(0);
                $table->string('customer_name', 191)->nullable();
                $table->string('customer_phone', 40)->nullable();
                $table->string('sync_status', 30)->default('pending')->index();
                $table->longText('payload_json')->nullable();
                $table->longText('response_json')->nullable();
                $table->text('error_message')->nullable();
                $table->timestamp('synced_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('daraz_sync_logs')) {
            Schema::create('daraz_sync_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('daraz_account_id')->nullable()->index();
                $table->unsignedBigInteger('product_id')->nullable()->index();
                $table->string('action', 40)->index()->comment('import_product, update_stock, update_price, update_product, sync_order, token_refresh');
                $table->string('status', 20)->default('success')->index();
                $table->string('endpoint', 150)->nullable();
                $table->longText('request_payload')->nullable();
                $table->longText('response_payload')->nullable();
                $table->text('message')->nullable();
                $table->timestamps();
            });
        }

        $now = now();

        if (Schema::hasTable('daraz_accounts') && DB::table('daraz_accounts')->count() === 0) {
            DB::table('daraz_accounts')->insert([
                'name'                  => 'Daraz Bangladesh (Main)',
                'country_code'          => 'bd',
                'gateway_url'           => 'https://api.daraz.bd/rest',
                'azan_api_base_url'     => 'https://api.azanwholesale.com',
                'price_percentage'      => 0.00,
                'default_package_weight'=> 0.50,
                'default_package_length'=> 15.00,
                'default_package_width' => 10.00,
                'default_package_height'=> 10.00,
                'auto_sync_stock'       => true,
                'auto_sync_price'       => true,
                'auto_sync_orders'      => true,
                'is_active'             => false,
                'created_at'            => $now,
                'updated_at'            => $now,
            ]);
        }

        if (Schema::hasTable('permissions')) {
            foreach (self::PERMISSIONS as $perm) {
                DB::table('permissions')->insertOrIgnore([
                    'name'       => $perm,
                    'guard_name' => 'web',
                    'group_name' => 'daraz',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $roleIds = DB::table('roles')->where('name', 'SuperAdmin')->pluck('id');
            $permIds = DB::table('permissions')
                ->whereIn('name', self::PERMISSIONS)
                ->where('guard_name', 'web')
                ->pluck('id');

            foreach ($roleIds as $roleId) {
                foreach ($permIds as $permId) {
                    DB::table('role_has_permissions')->insertOrIgnore([
                        'permission_id' => $permId,
                        'role_id'       => $roleId,
                    ]);
                }
            }

            if (class_exists(\Spatie\Permission\PermissionRegistrar::class)) {
                app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            $ids = DB::table('permissions')->whereIn('name', self::PERMISSIONS)->pluck('id');
            DB::table('role_has_permissions')->whereIn('permission_id', $ids)->delete();
            DB::table('permissions')->whereIn('name', self::PERMISSIONS)->delete();
        }

        Schema::dropIfExists('daraz_sync_logs');
        Schema::dropIfExists('daraz_order_syncs');
        Schema::dropIfExists('daraz_product_mappings');
        Schema::dropIfExists('daraz_category_mappings');
        Schema::dropIfExists('daraz_accounts');
    }
};
