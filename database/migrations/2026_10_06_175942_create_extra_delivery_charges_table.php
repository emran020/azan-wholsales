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
        Schema::create('extra_delivery_charges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->unsignedBigInteger('reseller_id')->nullable();
            $table->unsignedBigInteger('reseller_store_id')->nullable();
            $table->decimal('old_shipping_charge', 12, 2)->default(0);
            $table->decimal('extra_shipping_charge', 12, 2)->default(0);
            $table->decimal('total_shipping_charge', 12, 2)->default(0);
            $table->text('reason')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('order_id')->references('id')->on('product_orders')->onDelete('cascade');
            $table->foreign('reseller_id')->references('id')->on('resellers')->onDelete('set null');
            $table->foreign('reseller_store_id')->references('id')->on('reseller_stores')->onDelete('set null');
            $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('extra_delivery_charges');
    }
};
