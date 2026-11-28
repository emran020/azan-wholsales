<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('reseller_api_consumption_logs')) {
            return;
        }

        $existingIndexes = collect(DB::select('SHOW INDEX FROM reseller_api_consumption_logs'))
            ->pluck('Key_name')
            ->unique()
            ->all();

        Schema::table('reseller_api_consumption_logs', function (Blueprint $table) use ($existingIndexes) {
            if (!in_array('idx_reseller_api_logs_endpoint_created', $existingIndexes, true)) {
                $table->index(['endpoint', 'created_at'], 'idx_reseller_api_logs_endpoint_created');
            }

            if (!in_array('idx_reseller_api_logs_endpoint_method_status', $existingIndexes, true)) {
                $table->index(['endpoint', 'method', 'status_code'], 'idx_reseller_api_logs_endpoint_method_status');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('reseller_api_consumption_logs')) {
            return;
        }

        $existingIndexes = collect(DB::select('SHOW INDEX FROM reseller_api_consumption_logs'))
            ->pluck('Key_name')
            ->unique()
            ->all();

        Schema::table('reseller_api_consumption_logs', function (Blueprint $table) use ($existingIndexes) {
            if (in_array('idx_reseller_api_logs_endpoint_created', $existingIndexes, true)) {
                $table->dropIndex('idx_reseller_api_logs_endpoint_created');
            }

            if (in_array('idx_reseller_api_logs_endpoint_method_status', $existingIndexes, true)) {
                $table->dropIndex('idx_reseller_api_logs_endpoint_method_status');
            }
        });
    }
};
