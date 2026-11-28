<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('reseller_api_consumption_logs')) {
            Schema::create('reseller_api_consumption_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('reseller_id')->nullable()->index();
                $table->string('endpoint');
                $table->string('method', 16);
                $table->unsignedSmallInteger('status_code')->index();
                $table->string('ip', 45)->nullable()->index();
                $table->timestamp('created_at')->useCurrent()->index();

                $table->index(['reseller_id', 'created_at'], 'idx_reseller_api_logs_reseller_created');
                $table->index(['reseller_id', 'status_code'], 'idx_reseller_api_logs_reseller_status');
                $table->index(['status_code', 'created_at'], 'idx_reseller_api_logs_status_created');
            });
        } elseif (!Schema::hasColumn('reseller_api_consumption_logs', 'ip')) {
            Schema::table('reseller_api_consumption_logs', function (Blueprint $table) {
                $table->string('ip', 45)->nullable()->index()->after('status_code');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseller_api_consumption_logs');
    }
};

