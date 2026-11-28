<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reseller_payment_receives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('reseller_id')->nullable();
            $table->unsignedBigInteger('customer_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('reseller_store_id')->nullable();

            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->date('date')->nullable();
            $table->boolean('reseller_receive_status')->default(false);
            $table->boolean('status')->default(true);

            $table->string('reference_no')->nullable();
            $table->string('paid_by')->nullable();
            $table->string('attachment')->nullable();
            $table->string('note')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('reseller_id')->references('id')->on('resellers')->nullOnDelete();
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
            $table->foreign('order_id')->references('id')->on('product_orders')->nullOnDelete();
            $table->foreign('reseller_store_id')->references('id')->on('reseller_stores')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reseller_payment_receives');
    }
};
