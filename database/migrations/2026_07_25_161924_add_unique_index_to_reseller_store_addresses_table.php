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
        Schema::table('reseller_store_addresses', function (Blueprint $table) {
            $table->unique(['reseller_store_id', 'address', 'district_id', 'area_id', 'zip_code', 'deleted_at'], 'unique_store_address');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reseller_store_addresses', function (Blueprint $table) {
            $table->dropIndex('unique_store_address');
        });
    }
};
