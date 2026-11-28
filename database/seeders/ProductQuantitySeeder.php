<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductQuantitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_quantities')->insert([
            'product_id' =>1,
            'warehouse_id' =>2,
            'quantity' =>5,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>1,
            'warehouse_id' =>1,
            'quantity' =>7,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>2,
            'warehouse_id' =>1,
            'quantity' =>20,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>3,
            'warehouse_id' =>1,
            'quantity' =>12,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>4,
            'warehouse_id' =>1,
            'quantity' =>10,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>5,
            'warehouse_id' =>1,
            'quantity' =>9,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>6,
            'warehouse_id' =>1,
            'quantity' =>11,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>7,
            'warehouse_id' =>1,
            'quantity' =>8,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>9,
            'warehouse_id' =>1,
            'quantity' =>20,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>10,
            'warehouse_id' =>1,
            'quantity' =>22,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>11,
            'warehouse_id' =>1,
            'quantity' =>12,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>12,
            'warehouse_id' =>1,
            'quantity' =>13,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>13,
            'warehouse_id' =>1,
            'quantity' =>14,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>14,
            'warehouse_id' =>1,
            'quantity' =>15,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>15,
            'warehouse_id' =>1,
            'quantity' =>14,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>16,
            'warehouse_id' =>1,
            'quantity' =>22,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>17,
            'warehouse_id' =>1,
            'quantity' =>30,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>18,
            'warehouse_id' =>1,
            'quantity' =>21,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>19,
            'warehouse_id' =>1,
            'quantity' =>12,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_quantities')->insert([
            'product_id' =>20,
            'warehouse_id' =>1,
            'quantity' =>20,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
