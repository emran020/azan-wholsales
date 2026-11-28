<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductOrderItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_order_id')->constrained('product_orders')->onDelete('cascade');
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes')->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('cascade');

            $table->string('product_name');
            $table->string('product_type');
            $table->string('product_sku');
            $table->string('product_color')->nullable();
            $table->string('product_image_thumb')->nullable();
            $table->text('short_description')->nullable();

            $table->decimal('cost_price');
            $table->decimal('unit_price');
            $table->decimal('unit_discount')->default(0);
            $table->decimal('price')->default(0);
            $table->integer('quantity')->default(0);
            $table->integer('sale_quantity')->default(0);
            $table->integer('return_quantity')->default(0);

            $table->decimal('total_discount')->default(0);
            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->decimal('taxes_value')->default(0);
            $table->decimal('total_amount',19,2)->default(0);
            
            $table->tinyInteger('status')->default(1)->comment('Cancel=0, Pending=1, Partial=2');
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
        Schema::dropIfExists('product_order_items');
    }
}
