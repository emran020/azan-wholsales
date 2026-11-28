<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSizeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_sizes')->insert([
            'name' =>'S',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_sizes')->insert([
            'name' =>'M',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_sizes')->insert([
            'name' =>'L',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_sizes')->insert([
            'name' =>'XL',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_sizes')->insert([
            'name' =>'XXL',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_sizes')->insert([
            'name' =>'XS',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
