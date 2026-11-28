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
            $table->boolean('is_with_discount')->default(0)->after('delivery_charge_amount')->comment('1 if return was processed with discount adjustment');
            $table->decimal('discount_amount', 12, 2)->default(0.00)->after('is_with_discount')->comment('Discount amount deducted on return');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_returns', function (Blueprint $table) {
            $table->dropColumn(['is_with_discount', 'discount_amount']);
        });
    }
};

