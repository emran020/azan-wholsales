<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePurchaseReturnsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade');

            $table->date('purchase_return_date')->nullable();
            $table->string('reference_no')->nullable();
            
            $table->string('purchase_return_note')->nullable();
            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('payment_gateway')->nullable()->enum('Cash','Bank','Bkash','Nagad','Rocket');
            $table->string('transaction_id')->nullable();

            $table->integer('total_qty')->default(0);
            $table->decimal('total_amount',15,2)->default(0);
            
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
        Schema::dropIfExists('purchase_returns');
    }
}
