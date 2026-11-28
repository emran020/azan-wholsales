<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseRuturnItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchase_return_items')->insert([
            'purchase_return_id' =>1,
            'product_id' =>1,
            'supplier_id' =>1,
            'warehouse_id' =>1,

            'previous_average_cost' =>100,
            'purchase_cost' =>150,
            'return_quantity' =>5,
            'expire_date' =>'2023-03-03',
            'purchase_date' =>'2022-03-03',
            'total_cost' =>750,
        ]);

        DB::table('purchase_return_items')->insert([
            'purchase_return_id' =>2,
            'product_id' =>9,
            'supplier_id' =>2,
            'warehouse_id' =>1,

            'previous_average_cost' =>200,
            'purchase_cost' =>250,
            'return_quantity' =>5,
            'expire_date' =>'2023-03-03',
            'purchase_date' =>'2022-03-09',
            'total_cost' =>1250,
        ]);

        DB::table('purchase_return_items')->insert([
            'purchase_return_id' =>2,
            'product_id' =>13,
            'supplier_id' =>1,
            'warehouse_id' =>1,

            'previous_average_cost' =>200,
            'purchase_cost' =>250,
            'return_quantity' =>5,
            'expire_date' =>'2023-03-03',
            'purchase_date' =>'2022-03-06',
            'total_cost' =>1250,
        ]);
    }
}
