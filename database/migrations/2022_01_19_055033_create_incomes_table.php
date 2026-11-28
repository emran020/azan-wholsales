<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->date('income_date');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->string('income_source'); //income source as table name
            $table->integer('income_source_id')->nullable();
            $table->string('income_source_name')->nullable();  //income others source
            $table->foreignId('income_name_id')->constrained('chart_items')->onDelete('cascade');
            $table->string('income_name')->nullable();
            $table->integer('income_quantity')->default(0);
            $table->decimal('income_amount',15,2)->default(0);
            $table->string('transection_type');
            $table->string('check_number')->nullable();
            $table->longText('income_des')->nullable();
            $table->string('income_br')->nullable(); // income brance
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
        Schema::dropIfExists('incomes');
    }
}
