<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('product_orders', 'store_address_id')) {
                $table->unsignedBigInteger('store_address_id')->nullable()->after('area_id');
                $table->foreign('store_address_id')->references('id')->on('reseller_store_addresses')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            if (Schema::hasColumn('product_orders', 'store_address_id')) {
                $table->dropForeign(['store_address_id']);
                $table->dropColumn('store_address_id');
            }
        });
    }
};
