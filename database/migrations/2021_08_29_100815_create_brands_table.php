<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBrandsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('code')->nullable();
            $table->string('brand_name')->nullable();
            $table->string('slug')->unique();

            $table->string('logo')->nullable();
            $table->string('logo_alt')->nullable();
            $table->string('logo_description')->nullable();
            
            $table->string('banner')->nullable();
            $table->string('banner_alt')->nullable();
            $table->string('banner_description')->nullable();
            $table->tinyInteger('special')->default(0);
            
            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('status')->default(1);
            $table->integer('updated_by')->nullable();
            $table->integer('created_by')->nullable();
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
        Schema::dropIfExists('brands');
    }
}
