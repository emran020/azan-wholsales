<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained()->onDelete('cascade');
            $table->boolean('is_default')->default(0);
            $table->string('image')->nullable();
            $table->string('large_image')->nullable();
            $table->text('image_alt_tag')->nullable();
            $table->longText('image_description')->nullable();
            $table->string('image_thumb')->nullable();
            $table->text('image_thumb_alt_tag')->nullable();
            $table->longText('image_thumb_description')->nullable();
            $table->string('image_thumb2')->nullable();
            $table->text('image_thumb2_alt_tag')->nullable();
            $table->longText('image_thumb2_description')->nullable();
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
        Schema::dropIfExists('product_images');
    }
}
