<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->string('expense_source'); //expense source as table name
            $table->integer('expense_source_id')->nullable();
            $table->string('expense_source_name')->nullable();  //expense others source
            $table->foreignId('expense_name_id')->constrained('chart_items')->onDelete('cascade');
            $table->string('expense_name')->nullable();
            $table->integer('expense_quantity')->nullable();
            $table->decimal('expense_amount',15,2);
            $table->string('transection_type');
            $table->string('check_number')->nullable();
            $table->longText('expense_des')->nullable();
            $table->string('expense_br')->nullable(); //expense branch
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
        Schema::dropIfExists('expenses');
    }
}
