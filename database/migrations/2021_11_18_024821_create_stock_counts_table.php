<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateStockCountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('stock_counts', function (Blueprint $table) {
            // $table->id();
            // $table->timestamp('date')->nullable();
            // $table->varchar('reference_no')->nullable();
            // $table->int('warehouse_id')->nullable();
            // $table->varchar('type')->nullable();
            // $table->varchar('initial_file')->nullable();
            // $table->varchar('final_file')->nullable();
            // $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade')->nullable();
            // $table->foreignId('category_id')->constrained('categories')->onDelete('cascade')->nullable();
            // $table->text('note')->nullable();
            // $table->foreignId('product_id')->constrained('products')->onDelete('casecade')->nullable();
            // $table->int('rows')->nullable();
            // $table->int('differnces')->nullable();
            // $table->int('matches')->nullable();
            // $table->int('missing')->nullable();

            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('stock_counts');
    }
}
