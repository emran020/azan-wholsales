<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('resellers', function (Blueprint $table) {
            if (! Schema::hasColumn('resellers', 'api_key')) {
                $table->string('api_key', 64)->nullable()->unique();
            }
            if (! Schema::hasColumn('resellers', 'api_secret_hash')) {
                $table->string('api_secret_hash', 255)->nullable();
            }
            if (! Schema::hasColumn('resellers', 'margin_type')) {
                $table->string('margin_type', 20)->default('PERCENTAGE');
            }
            if (! Schema::hasColumn('resellers', 'margin_value')) {
                $table->decimal('margin_value', 10, 2)->default(0.00);
            }
            if (! Schema::hasColumn('resellers', 'webhook_url')) {
                $table->string('webhook_url', 255)->nullable();
            }
            if (! Schema::hasColumn('resellers', 'webhook_secret')) {
                $table->text('webhook_secret')->nullable();
            }
            if (! Schema::hasColumn('resellers', 'split_allowed')) {
                $table->boolean('split_allowed')->default(false);
            }
            if (! Schema::hasColumn('resellers', 'max_slippage_percent')) {
                $table->decimal('max_slippage_percent', 5, 2)->default(2.00);
            }
            if (! Schema::hasColumn('resellers', 'price_lock_minutes')) {
                $table->unsignedInteger('price_lock_minutes')->default(10);
            }
            if (! Schema::hasColumn('resellers', 'rate_limit_per_min')) {
                $table->unsignedInteger('rate_limit_per_min')->default(120);
            }
            if (! Schema::hasColumn('resellers', 'allowed_category_ids')) {
                $table->json('allowed_category_ids')->nullable();
            }
            if (! Schema::hasColumn('resellers', 'api_status')) {
                $table->string('api_status', 20)->default('ACTIVE')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('resellers', function (Blueprint $table) {
            $cols = array_filter([
                'api_key', 'api_secret_hash', 'margin_type', 'margin_value',
                'webhook_url', 'webhook_secret', 'split_allowed', 'max_slippage_percent',
                'price_lock_minutes', 'rate_limit_per_min', 'allowed_category_ids', 'api_status',
            ], fn (string $col) => Schema::hasColumn('resellers', $col));

            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
