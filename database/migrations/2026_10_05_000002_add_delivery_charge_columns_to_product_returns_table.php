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
        Schema::table('product_returns', function (Blueprint $table) {
            $table->boolean('is_with_delivery_charge')->default(0)->after('total_amount')->comment('1 if return was processed with delivery charge');
            $table->decimal('delivery_charge_amount', 12, 2)->default(0.00)->after('is_with_delivery_charge')->comment('Delivery charge amount associated with return');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {
            $table->dropColumn(['is_with_delivery_charge', 'delivery_charge_amount']);
        });
    }
};
