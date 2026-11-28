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
        Schema::create('redx_settlements', function (Blueprint $table) {
            $table->id();
            $table->integer('total_orders')->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('total_delivery_charge', 15, 2)->default(0);
            $table->decimal('total_redx_delivery_charge', 15, 2)->default(0);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('redx_settlement_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('redx_settlement_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_order_id')->constrained()->onDelete('cascade');
            $table->decimal('amount', 15, 2)->default(0);
            $table->decimal('delivery_charge', 15, 2)->default(0);
            $table->decimal('redx_delivery_charge', 15, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('redx_settlement_items');
        Schema::dropIfExists('redx_settlements');
    }
};
