<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            $table->integer('warehouse_id', false, false)->nullable()->after('id');
            $table->integer('wholesale_customer_payment_id', false, false)->nullable()->after('warehouse_id');
        });
    }

    public function down(): void
    {
        Schema::table('customer_payments', function (Blueprint $table) {
            $table->dropColumn(['warehouse_id', 'wholesale_customer_payment_id']);
        });
    }
};
