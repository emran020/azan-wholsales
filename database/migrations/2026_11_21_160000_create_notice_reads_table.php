<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('notice_reads')) {
            Schema::create('notice_reads', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('notice_id')->index();
                $table->unsignedBigInteger('reseller_id')->index();
                $table->timestamp('read_at')->useCurrent();

                $table->unique(['notice_id', 'reseller_id']);
            });

            // Backfill historical read records for specific-reseller notices
            DB::statement("
                INSERT IGNORE INTO notice_reads (notice_id, reseller_id, read_at)
                SELECT id, reseller_id, COALESCE(updated_at, created_at, NOW())
                FROM notices
                WHERE notice_type IS NULL
                  AND reseller_id IS NOT NULL
                  AND reseller_status = 'sepecifiq_reseller'
                  AND notice_status = 1
            ");
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('notice_reads');
    }
};
