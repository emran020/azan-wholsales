<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCustomerPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
            $table->foreignId('sales_id')->nullable()->constrained('product_orders')->onDelete('cascade');
            $table->decimal('amount',15,2)->default(0);
            $table->string('reference_no')->nullable();
            $table->date('date')->nullable();
            $table->string('paid_by')->nullable()->enum('Cash','Cheque','Bkash','Nagad','Rocket','Credit Card','Gift Card','Online Payment','Other');
            $table->string('pcc_no')->nullable();
            $table->string('pcc_holder')->nullable();
            $table->string('phone')->nullable();
            $table->string('cheque_no')->nullable();
            $table->string('gift_card_no')->nullable();
            $table->string('mobile_banking')->nullable();
            $table->string('attachment')->nullable();
            $table->string('note')->nullable();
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
        Schema::dropIfExists('customer_payments');
    }
}
