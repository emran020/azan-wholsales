<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSupplierPaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->onDelete('cascade');
            $table->decimal('amount',15,2)->default(0);
            $table->string('reference_no')->nullable();
            $table->date('date')->nullable();
            $table->string('paid_by')->nullable()->enum('Cash','Cheque','Bkash','Nagad','Rocket','Credit Card','Gift Card','Other');
            $table->string('pcc_no')->nullable();
            $table->string('pcc_holder')->nullable();
            $table->string('phone')->nullable();
            $table->string('cheque_no')->nullable();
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
        Schema::dropIfExists('supplier_payments');
    }
}
