<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductReturnItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_return_id')->constrained('product_returns')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');  
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');    
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes')->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('cascade');
  
            $table->string('product_name')->nullable();
            $table->string('product_sku')->nullable();
            $table->string('product_type')->nullable();
            $table->decimal('cost_price')->default(0);
            $table->decimal('unit_price')->default(0);
            $table->decimal('unit_discount')->default(0);
            $table->decimal('price')->default(0);
            $table->integer('quantity')->default(0);
            $table->decimal('total_discount')->default(0);
            $table->decimal('subtotal',15,2)->default(0); 
            $table->decimal('total_amount',15,2)->default(0);

            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_return_items');
    }
}
