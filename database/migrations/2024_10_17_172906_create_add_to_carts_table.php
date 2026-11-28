<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('add_to_carts', function (Blueprint $table) {
            $table->id();
            $table->string('product_id')->nullable();
            $table->string('warehouse_id')->nullable();
            $table->string('user_id')->nullable();
            $table->string('customer_id')->nullable();
            $table->string('brand_id')->nullable();
            $table->string('from')->nullable();
            $table->string('name')->nullable();
            $table->string('sku')->nullable();
            $table->string('product_type')->nullable();
            $table->string('product_size_id')->nullable();
            $table->string('product_color_id')->nullable();
            $table->decimal('cost_price',15,2)->nullable();
            $table->decimal('price',15,2)->nullable();
            $table->decimal('sale_price',15,2)->nullable();
            $table->decimal('offer_price',15,2)->nullable();
            $table->decimal('quantity',15,2)->nullable();
            $table->decimal('sale_quantity',15,2)->nullable();
            $table->decimal('tax_rate',15,2)->nullable();
            $table->date('offer_start_date')->nullable();
            $table->date('offer_end_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('add_to_carts');
    }
}
