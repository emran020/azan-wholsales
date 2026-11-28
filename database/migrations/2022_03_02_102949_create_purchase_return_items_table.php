<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReturnItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_return_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_return_id')->constrained('purchase_returns')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');  
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            
            $table->decimal('previous_average_cost')->default(0);
            $table->decimal('purchase_cost')->default(0);
            $table->integer('quantity')->default(0);
            $table->integer('quantity_received')->default(0);
            $table->integer('return_quantity')->default(0);

            $table->date('expire_date')->nullable();
            $table->date('purchase_date')->nullable();

            $table->decimal('total_cost',15,2)->default(0);
            $table->string('supplier_part_no')->nullable();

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
        Schema::dropIfExists('purchase_return_items');
    }
}
