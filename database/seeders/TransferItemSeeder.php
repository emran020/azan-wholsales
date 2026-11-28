<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('transfer_items')->insert([
            'transfer_id'=>1,
            'product_id'=>2,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'quantity_balance'=>50,
            'unit_quantity'=>5
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>1,
            'product_id'=>3,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'quantity_balance'=>50,
            'unit_quantity'=>5
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>2,
            'product_id'=>4,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'quantity_balance'=>50,
            'unit_quantity'=>5
        ]);
        DB::table('transfer_items')->insert([
            'transfer_id'=>2,
            'product_id'=>5,
            'product_unit_id'=>1,
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'quantity_balance'=>50,
            'unit_quantity'=>5
        ]);
    }
}
