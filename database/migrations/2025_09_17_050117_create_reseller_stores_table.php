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
        Schema::create('reseller_stores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reseller_id')->index();
            $table->string('app_id')->nullable();
            $table->string('secret_key')->nullable();
            $table->string('store_name');
            $table->string('store_type')->nullable();
            $table->string('store_url')->nullable();
            $table->string('store_phone')->nullable();
            $table->string('store_address')->nullable();
            $table->unsignedBigInteger('store_owner_id')->nullable();
            $table->string('trade_license')->nullable();
            $table->string('store_zip_code', 20)->nullable();
            $table->unsignedBigInteger('store_country_id')->nullable();
            $table->unsignedBigInteger('store_district_id')->nullable();
            $table->unsignedBigInteger('store_division_id')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('logo')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Rollback the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reseller_stores');
    }
};
