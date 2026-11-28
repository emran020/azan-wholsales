<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_update_notifications', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('product_id')->nullable();
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->bigInteger('mrp_price')->nullable();
            $table->bigInteger('wholesale_price')->nullable();
            $table->boolean('status')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_update_notifications');
    }
};