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
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->unsignedBigInteger('store_area_id')->nullable()->after('store_district_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->dropColumn('store_area_id');
        });
    }
};
