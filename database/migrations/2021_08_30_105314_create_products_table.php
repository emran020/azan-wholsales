<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // 1st step 
            $table->foreignId('brand_id')->constrained('brands')->onDelete('cascade');
            $table->foreignId('product_size_id')->nullable()->constrained('product_sizes')->onDelete('cascade');
            $table->foreignId('product_color_id')->nullable()->constrained('product_colors')->onDelete('cascade');
            $table->foreignId('manufacture_country_id')->nullable()->constrained('manufacture_countries')->onDelete('cascade');
            $table->foreignId('product_availability_id')->nullable()->constrained('product_availabilities')->onDelete('cascade'); 
            //product_availability mean product available time for upcomming product 

            $table->integer('product_type')->default(1);
            $table->string('sku')->nullable();
            $table->string('name')->nullable();
            $table->string('slug')->nullable();
            $table->decimal('cost_price')->default(0);
            $table->boolean('top_selling')->default(0);
            $table->decimal('stock_aleart')->nullable();
            $table->enum('shipping_type', ['flat rate', 'free shipping', 'no free shipping'])->nullable();
            $table->integer('flat_rate_value')->nullable();
            $table->boolean('stock_avilability')->default(1);
            
            $table->boolean('publish')->default(1);
            $table->integer('showing_order')->nullable();
            $table->string('bar_code')->unique()->nullable();

            // 3rd step
            $table->foreignId('product_unit_id')->nullable()->constrained('product_units')->onDelete('cascade');
            $table->string('weight')->nullable();
            $table->string('length')->nullable();
            $table->string('width')->nullable();
            $table->string('height')->nullable();
            $table->integer('tax_rate')->nullable();
            $table->integer('featured')->nullable();
            $table->string('hsn_code')->nullable();

            // 4th step 
            $table->enum('visibility', ['CatalogSearch', 'Catalog'])->default('CatalogSearch');
            $table->boolean('group_display_type')->default(0); //Q
            $table->date('product_created_date')->nullable();
            $table->date('product_exp_date')->nullable();
            $table->string('packaging')->nullable();
            $table->string('mfr_part_number')->nullable();
            $table->string('manual')->nullable();

            $table->longText('description')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('specifications')->nullable();
            $table->longText('warning')->nullable();
            
            $table->text('meta_title')->nullable();
            $table->text('meta_keyword')->nullable();
            $table->text('meta_description')->nullable();

            $table->integer('views')->nullable();
            $table->boolean('hide_shop')->default(0);
            $table->boolean('hide_pos')->default(0);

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
        Schema::dropIfExists('products');
    }
}
