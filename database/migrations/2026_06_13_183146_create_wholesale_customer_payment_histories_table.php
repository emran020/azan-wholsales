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
        Schema::create('wholesale_customer_payment_histories', function (Blueprint $table) {
             $table->id();
            $table->foreignId('customer_id')->constrained('customers')->onDelete('cascade');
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

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wholesale_customer_payment_histories');
    }
};
