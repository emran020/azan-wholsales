<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCategoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('code')->unique()->nullable();
            $table->string('slug')->unique();

            $table->string('cover_photo')->nullable();
            $table->string('cover_photo_alt')->nullable();
            $table->string('cover_photo_description')->nullable();
            
            $table->string('banner_photo')->nullable();
            $table->string('banner_photo_alt')->nullable();
            $table->string('banner_photo_description')->nullable();

            $table->boolean('top_menu')->default(0);
            $table->boolean('special')->default(0);
            $table->string('special_category_image')->nullable();
            $table->boolean('home_view')->default(0);
            
            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();

            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->softDeletes();
            $table->index('slug');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('categories');
    }
}
