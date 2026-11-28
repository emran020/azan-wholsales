<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSiteUrisTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('site_uris', function (Blueprint $table) {
            $table->id();
            $table->boolean('publish')->default(1);
            $table->string('table');
            $table->bigInteger('table_id');
            $table->string('slug');
            $table->text('meta_title');
            $table->text('meta_keyword');
            $table->text('meta_description');
            $table->integer('product_type')->default(1);
            $table->integer('created_by');
            $table->integer('updated_by');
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
        Schema::dropIfExists('site_uris');
    }
}
