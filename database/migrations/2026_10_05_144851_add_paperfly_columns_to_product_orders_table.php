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
        Schema::table('product_orders', function (Blueprint $table) {
            $table->boolean('paperfly_status')->default(false);
            $table->decimal('paperfly_collection_amount', 10, 2)->nullable();
            $table->decimal('paperfly_delivery_charge', 10, 2)->nullable();
            $table->string('paperfly_tracking_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_orders', function (Blueprint $table) {
            $table->dropColumn(['paperfly_status', 'paperfly_collection_amount', 'paperfly_delivery_charge']);
        });
    }
};
