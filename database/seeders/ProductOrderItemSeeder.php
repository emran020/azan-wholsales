<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductOrderItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_order_items')->insert([
            'product_order_id' =>1,
            'brand_id' =>4,
            'product_id' =>19,
            'warehouse_id'=>1,
            'product_name' =>'Wet n Wild MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'sdijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);
        DB::table('product_order_items')->insert([
            'product_order_id' =>1,
            'brand_id' =>5,
            'product_id' =>15,
            'warehouse_id'=>1,
            'product_name' =>'MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'ijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);

        DB::table('product_order_items')->insert([
            'product_order_id' =>2,
            'brand_id' =>5,
            'product_id' =>9,
            'warehouse_id'=>2,
            'product_name' =>'MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'ijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);

        DB::table('product_order_items')->insert([
            'product_order_id' =>2,
            'brand_id' =>5,
            'product_id' =>11,
            'warehouse_id'=>2,
            'product_name' =>'MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'ijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);

        DB::table('product_order_items')->insert([
            'product_order_id' =>3,
            'brand_id' =>5,
            'product_id' =>13,
            'warehouse_id'=>1,
            'product_name' =>'MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'ijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);

        DB::table('product_order_items')->insert([
            'product_order_id' =>3,
            'brand_id' =>5,
            'product_id' =>14,
            'warehouse_id'=>2,
            'product_name' =>'MegaLast Lip Color Sugar Plum Fairy',
            'product_type'=>1,
            'product_sku'=>'ijfoijo5468',
            'product_color_id'=>NULL,
            'product_size_id'=>NULL,
            'product_image_thumb'=>'01.png',
            'short_description'=>'Soluta numquam placeat earum fuga tempora tempore aut provident.',
            'cost_price' =>100,
            'unit_price' =>150,
            'unit_discount' =>5,
            'price' =>145,
            'quantity' =>5,
            'total_discount' =>25,
            'total_amount' =>725,
        ]);
    }
}
