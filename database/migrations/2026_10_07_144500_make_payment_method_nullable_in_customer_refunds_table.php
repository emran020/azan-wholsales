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
        Schema::table('customer_refunds', function (Blueprint $table) {
            $table->string('payment_method', 50)->nullable()->change();
            $table->string('refund_type', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_refunds', function (Blueprint $table) {
            $table->string('payment_method', 50)->nullable(false)->change();
            $table->string('refund_type', 50)->default('order_return')->nullable(false)->change();
        });
    }
};

