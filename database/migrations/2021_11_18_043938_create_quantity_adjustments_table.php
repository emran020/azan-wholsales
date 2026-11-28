<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuantityAdjustmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quantity_adjustments', function (Blueprint $table) {
            $table->id();
            $table->timestamp('date');
            $table->string('reference_no')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('note')->nullable();
            $table->string('attachment')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }/**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quantity_adjustments');
    }
}
