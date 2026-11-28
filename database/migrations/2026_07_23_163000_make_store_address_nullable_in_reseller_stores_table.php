<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->string('store_address')->nullable()->change();
            $table->string('store_zip_code', 20)->nullable()->change();
            $table->unsignedBigInteger('store_country_id')->nullable()->change();
            $table->unsignedBigInteger('store_district_id')->nullable()->change();
            $table->unsignedBigInteger('store_division_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->string('store_address')->nullable(false)->change();
        });
    }
};
