<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('wholesalers')) {
            Schema::create('wholesalers', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->string('name', 100);
                $table->string('slug', 60)->unique();
                $table->string('adapter_driver', 50)->default('generic_rest');
                $table->unsignedBigInteger('warehouse_id')->nullable()->index();
                $table->string('api_base_url', 255)->nullable();
                $table->longText('api_credentials')->nullable();
                $table->text('webhook_secret')->nullable();
                $table->integer('priority_score')->default(10);
                $table->decimal('health_score', 5, 2)->default(100.00);
                $table->unsignedInteger('rate_limit_per_min')->default(60);
                $table->unsignedInteger('sync_interval_minutes')->default(15);
                $table->boolean('supports_webhooks')->default(false);
                $table->boolean('supports_cancel')->default(false);
                $table->string('status', 20)->default('ACTIVE')->index();
                $table->timestamp('last_synced_at')->nullable();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('master_products')) {
            Schema::create('master_products', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->unsignedBigInteger('product_id')->nullable()->unique();
                $table->string('master_sku', 64)->unique();
                $table->string('title', 255);
                $table->longText('description')->nullable();
                $table->unsignedBigInteger('brand_id')->nullable()->index();
                $table->unsignedBigInteger('category_id')->nullable()->index();
                $table->string('upc_ean', 50)->nullable()->unique();
                $table->string('mpn', 80)->nullable()->index();
                $table->decimal('base_price', 12, 2)->default(0.00);
                $table->unsignedInteger('total_available_stock')->default(0)->index();
                $table->char('currency', 3)->default('BDT');
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
                $table->softDeletes();
            });
        }

        if (! Schema::hasTable('wholesaler_products')) {
            Schema::create('wholesaler_products', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('wholesaler_id');
                $table->uuid('master_product_id');
                $table->string('wholesaler_sku', 100);
                $table->string('wholesaler_title', 255)->nullable();
                $table->integer('current_stock')->default(0);
                $table->integer('reserved_stock')->default(0);
                $table->decimal('wholesale_price', 12, 2);
                $table->decimal('previous_wholesale_price', 12, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('raw_metadata')->nullable();
                $table->timestamp('last_synced_at')->useCurrent();
                $table->timestamps();

                $table->foreign('wholesaler_id')->references('id')->on('wholesalers')->cascadeOnDelete();
                $table->foreign('master_product_id')->references('id')->on('master_products')->cascadeOnDelete();
                $table->unique(['wholesaler_id', 'wholesaler_sku'], 'wp_wholesaler_sku_unique');
                $table->index(['master_product_id', 'is_active', 'current_stock', 'wholesale_price'], 'idx_routing_lookup');
            });
        }

        if (! Schema::hasTable('product_dedup_reviews')) {
            Schema::create('product_dedup_reviews', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('wholesaler_id');
                $table->string('wholesaler_sku', 100);
                $table->string('incoming_title', 255);
                $table->string('incoming_upc_ean', 50)->nullable();
                $table->string('incoming_brand', 100)->nullable();
                $table->decimal('incoming_price', 12, 2)->default(0.00);
                $table->integer('incoming_stock')->default(0);
                $table->uuid('suggested_master_product_id')->nullable();
                $table->decimal('confidence_score', 5, 2)->default(0.00);
                $table->string('status', 20)->default('PENDING')->index();
                $table->json('raw_payload')->nullable();
                $table->unsignedBigInteger('reviewed_by')->nullable();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamps();

                $table->foreign('wholesaler_id')->references('id')->on('wholesalers')->cascadeOnDelete();
                $table->foreign('suggested_master_product_id')->references('id')->on('master_products')->nullOnDelete();
                $table->unique(['wholesaler_id', 'wholesaler_sku'], 'dedup_wholesaler_sku_unique');
            });
        }

        if (! Schema::hasTable('stock_movements')) {
            Schema::create('stock_movements', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('wholesaler_product_id')->index();
                $table->string('movement_type', 20)->index();
                $table->integer('quantity');
                $table->integer('before_stock');
                $table->integer('after_stock');
                $table->string('reference_type', 40)->nullable();
                $table->string('reference_id', 100)->nullable()->index();
                $table->string('notes', 255)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamp('created_at')->useCurrent()->index();

                $table->foreign('wholesaler_product_id')->references('id')->on('wholesaler_products')->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('routed_orders')) {
            Schema::create('routed_orders', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->unsignedBigInteger('reseller_id')->index();
                $table->unsignedBigInteger('product_order_id')->nullable()->index();
                $table->string('reseller_order_id', 100);
                $table->decimal('total_amount', 12, 2)->default(0.00);
                $table->decimal('total_wholesale_cost', 12, 2)->default(0.00);
                $table->char('currency', 3)->default('BDT');
                $table->string('status', 30)->default('PENDING')->index();
                $table->string('failure_reason', 500)->nullable();
                $table->string('tracking_number', 120)->nullable()->index();
                $table->string('carrier', 80)->nullable();
                $table->json('shipping_address');
                $table->boolean('is_split')->default(false);
                $table->timestamps();

                $table->unique(['reseller_id', 'reseller_order_id'], 'routed_orders_reseller_idempotency_unique');
            });
        }

        if (! Schema::hasTable('routed_order_items')) {
            Schema::create('routed_order_items', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('routed_order_id')->index();
                $table->uuid('master_product_id');
                $table->string('master_sku', 64);
                $table->unsignedInteger('quantity');
                $table->unsignedInteger('fulfilled_quantity')->default(0);
                $table->decimal('quoted_wholesale_price', 12, 2);
                $table->decimal('unit_reseller_price', 12, 2);
                $table->decimal('line_total', 12, 2);
                $table->timestamps();

                $table->foreign('routed_order_id')->references('id')->on('routed_orders')->cascadeOnDelete();
                $table->foreign('master_product_id')->references('id')->on('master_products')->restrictOnDelete();
            });
        }

        if (! Schema::hasTable('order_routings')) {
            Schema::create('order_routings', function (Blueprint $table) {
                $table->uuid('id')->primary();
                $table->uuid('routed_order_id')->index();
                $table->uuid('routed_order_item_id')->index();
                $table->uuid('wholesaler_id')->index();
                $table->uuid('wholesaler_product_id');
                $table->string('wholesaler_order_id', 100)->nullable()->index();
                $table->unsignedInteger('attempt_number')->default(1);
                $table->unsignedInteger('allocated_quantity');
                $table->decimal('actual_unit_cost', 12, 2);
                $table->string('status', 20)->default('RETRYING')->index();
                $table->string('error_code', 60)->nullable();
                $table->json('response_payload')->nullable();
                $table->unsignedInteger('latency_ms')->default(0);
                $table->timestamps();

                $table->foreign('routed_order_id')->references('id')->on('routed_orders')->cascadeOnDelete();
                $table->foreign('routed_order_item_id')->references('id')->on('routed_order_items')->cascadeOnDelete();
                $table->foreign('wholesaler_id')->references('id')->on('wholesalers')->restrictOnDelete();
                $table->foreign('wholesaler_product_id')->references('id')->on('wholesaler_products')->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_routings');
        Schema::dropIfExists('routed_order_items');
        Schema::dropIfExists('routed_orders');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('product_dedup_reviews');
        Schema::dropIfExists('wholesaler_products');
        Schema::dropIfExists('master_products');
        Schema::dropIfExists('wholesalers');
    }
};
