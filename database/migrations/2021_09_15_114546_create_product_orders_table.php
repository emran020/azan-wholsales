<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_orders', function (Blueprint $table){
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            $table->boolean('pos')->default(0);

            $table->foreignId('country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->foreignId('division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            $table->foreignId('district_id')->nullable()->constrained('districts')->onDelete('cascade');
            $table->foreignId('area_id')->nullable()->constrained('areas')->onDelete('cascade');

            $table->foreignId('billing_country_id')->nullable()->constrained('countries')->onDelete('cascade');
            $table->foreignId('billing_division_id')->nullable()->constrained('divisions')->onDelete('cascade');
            $table->foreignId('billing_district_id')->nullable()->constrained('districts')->onDelete('cascade');
            $table->foreignId('billing_area_id')->nullable()->constrained('areas')->onDelete('cascade');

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
            $table->string('payment_getway')->nullable();
            
            $table->integer('total_qty')->default(0);
            $table->decimal('total_amount',15,2)->default(0);
            $table->decimal('discounts')->default(0);

            $table->string('coupon_code')->nullable();
            $table->string('coupon_type')->nullable();
            $table->decimal('coupon_discount')->default(0);

            $table->foreignId('tax_rate_id')->nullable()
            ->constrained('tax_rates')->onDelete('cascade');
            $table->decimal('taxes_value')->nullable()->default(0);

            $table->decimal('sub_total',15,2)->default(0);
            $table->string('shipping_type')->nullable();
            $table->string('shipping_time')->nullable();
            $table->decimal('shipping_charge')->default(0);

            $table->decimal('order_discount')->default(0);

            $table->decimal('grand_total',15,2)->default(0);
            
            $table->decimal('paid',15,2)->default(0);
            $table->decimal('due',15,2)->default(0);
            $table->date('due_date')->nullable();
            $table->tinyInteger('payment_status')->default(0)->comment('Due=0, Paid=1, Partial=2');

            $table->string('attachment')->nullable();
            $table->string('payment_term')->nullable();
            $table->string('transaction_id')->nullable();
            $table->tinyInteger('order_status')->default(1)
            ->comment('Cancel=0, Pending=1, Confirm=2, Hold=3, Shipped=4, Delivered=5, Partial-Delivered=6');

            $table->string('reson_for_cancellation')->nullable();
            $table->string('terms_and_condition')->nullable();
            $table->integer('process_by')->nullable();

            $table->date('order_date')->nullable();
            $table->string('sale_note')->nullable();
            $table->string('staff_note')->nullable();

            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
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
        Schema::dropIfExists('product_orders');
    }
}
