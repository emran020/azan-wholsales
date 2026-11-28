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
        Schema::create('customer_refunds', function (Blueprint $table) {
            $table->id();
            $table->string('refund_invoice', 50)->unique();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('return_id')->nullable()->index();
            $table->unsignedBigInteger('customer_id')->nullable()->index();
            $table->unsignedBigInteger('reseller_id')->nullable()->index();
            $table->unsignedBigInteger('warehouse_id')->nullable()->index();
            $table->tinyInteger('delivery_method')->default(0)->comment('0: Direct Retail, 1: Reseller Dropship');
            $table->decimal('refund_amount', 12, 2)->default(0.00)->comment('Wholesale/Order level refund reduction');
            $table->decimal('customer_refund_amount', 12, 2)->comment('Actual cash refunded to end customer');
            $table->decimal('reseller_profit_adjustment', 12, 2)->default(0.00)->comment('Clawback debited from reseller commission');
            $table->string('refund_type', 50)->default('order_return')->comment('order_return, cancellation, excess_payment, adjustment');
            $table->string('payment_method', 50)->comment('cash, bank, bkash, nagad, rocket, other');
            $table->string('bank_name', 100)->nullable();
            $table->string('account_number', 100)->nullable();
            $table->string('transaction_reference', 100)->nullable();
            $table->date('date');
            $table->text('reason')->nullable();
            $table->tinyInteger('status')->default(1)->comment('1: disbursed, 0: pending, 2: rejected');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('order_id')->references('id')->on('product_orders')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_refunds');
    }
};
