<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuantityAdjustmentItemsTable extends Migration
{
    
    public function up()
    {
        Schema::create('quantity_adjustment_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quantity_adjustment_id')->constrained('quantity_adjustments')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('product_quantity')->default(0);
            $table->string('type')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    } 
    public function down()
    {
        Schema::dropIfExists('quantity_adjustment_items');
    }
}
