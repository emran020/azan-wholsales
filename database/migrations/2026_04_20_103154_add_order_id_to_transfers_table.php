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
        Schema::table('transfers', function (Blueprint $table) {
            $table->unsignedBigInteger('order_id')->default(0)->after('to_warehouse_id');
            $table->unsignedBigInteger('adjustment_quantity')->default(0)->after('quantity');
            $table->enum('adjustment_status', ['pending', 'processing', 'completed', 'cancelled'])->after('status');
            $table->tinyInteger('adjustment_request_by')->after('received_by');
            $table->tinyInteger('adjustment_completed_by')->after('adjustment_request_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transfers', function (Blueprint $table) {
            $table->dropColumn('order_id');
            $table->dropColumn('adjustment_quantity');
            $table->dropColumn('adjustment_status');
            $table->dropColumn('adjustment_request_by');
            $table->dropColumn('adjustment_completed_by');
        });
    }
};
