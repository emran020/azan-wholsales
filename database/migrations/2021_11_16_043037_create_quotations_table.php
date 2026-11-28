<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuotationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->onDelete('cascade');
            $table->boolean('pos')->default(0);

            $table->boolean('product_order_publish')->default(1);
            $table->enum('customer_type',['register','guest'])->default('register');

            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->longText('address')->nullable();
            $table->string('company')->nullable();
            $table->string('reference_no')->nullable();

            $table->string('billing_name')->nullable();
            $table->string('billing_email')->nullable();
            $table->string('billing_phone')->nullable();
            $table->longText('billing_address')->nullable();
            $table->string('billing_company')->nullable();

            $table->string('comments')->nullable();
            $table->decimal('total_amount',15,2)->default(0);
            $table->decimal('discount_amount')->default(0);

            $table->string('coupon_code')->nullable();
            $table->string('coupon_type')->nullable();
            $table->decimal('coupon_discount')->default(0);

            $table->foreignId('tax_rate_id')->nullable()->constrained('tax_rates')->onDelete('cascade');
            $table->decimal('taxes_value')->default(0);

            $table->decimal('sub_total',15,2)->default(0);
            $table->decimal('subtotal_amount',15,2)->default(0);
            $table->decimal('order_discount')->default(0);
            
            $table->string('shipping_type')->nullable();
            $table->string('shipping_time')->nullable();
            $table->decimal('shipping_charge')->default(0);

            $table->integer('total_qty')->default(0);
            $table->decimal('grand_total',15,2)->default(0);
            
            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            $table->tinyInteger('order_status')->default(1)->comment('pending=1, complete=2, cancel=0');

            $table->date('quotation_date')->nullable();
            $table->string('note')->nullable();
            $table->integer('process_by')->nullable();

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
        Schema::dropIfExists('quotations');
    }
}
