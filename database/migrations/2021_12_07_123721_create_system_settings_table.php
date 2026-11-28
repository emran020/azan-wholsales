<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSystemSettingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('logo')->nullable();
            $table->string('logo2')->nullable();
            $table->string('site_name')->nullable();
            $table->string('language')->nullable();
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses');
            $table->string('accounting_method')->nullable();
            $table->integer('default_currency')->nullable();
            $table->integer('default_tax_rate')->nullable();
            $table->string('rows_per_page')->nullable();
            $table->string('version')->nullable();

            $table->integer('shipping_inside')->default(0);
            $table->integer('shipping_outside')->default(0);
            $table->integer('free_shipping_inside')->default(0);
            $table->integer('free_shipping_outside')->default(0);

            $table->string('meta_title')->nullable();
            $table->string('meta_keyword')->nullable();
            $table->string('meta_description')->nullable();

            $table->timestamps();
        });


    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('system_settings');
    }
}
