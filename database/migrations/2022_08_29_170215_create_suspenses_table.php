<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuspensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('suspenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('biller_id')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('cascade');
            
            $table->integer('total_qty')->default(0);
            // $table->decimal('total_amount',15,2)->default(0);

            // $table->string('coupon_code')->nullable();
            // $table->string('coupon_type')->nullable();
            // $table->decimal('coupon_discount')->default(0);

            // $table->foreignId('tax_rate_id')->nullable()
            // ->constrained('tax_rates')->onDelete('cascade');
            // $table->decimal('taxes_value')->nullable()->default(0);

            // $table->decimal('sub_total',15,2)->default(0);
            // $table->decimal('shipping_charge')->default(0);

            // $table->decimal('order_discount')->default(0);

            $table->decimal('grand_total',15,2)->default(0);
            

            // $table->date('order_date')->nullable();
            // $table->string('sale_note')->nullable();
            // $table->string('staff_note')->nullable();

            $table->string('reference_note')->nullable();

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
        Schema::dropIfExists('suspenses');
    }
}
