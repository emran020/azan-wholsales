<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class GroupProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 9,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 8,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 7,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 6,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 5,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 10,
            'product_id' => 4,
            'status' => 0,

        ]);
       
        DB::table('group_products')->insert([
            'group_product_id' => 20,
            'product_id' => 11,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 20,
            'product_id' => 12,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 20,
            'product_id' => 13,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 20,
            'product_id' => 14,
            'status' => 0,

        ]);
        DB::table('group_products')->insert([
            'group_product_id' => 20,
            'product_id' => 15,
            'status' => 0,

        ]);
       
    }
}
