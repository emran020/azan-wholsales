<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchase_items')->insert([
            'purchase_id'=>1,
            'product_id'=>1,
            'warehouse_id'=>1,
            'supplier_id'=>1,
            'previous_average_cost'=>10,
            'purchase_cost'=>100,
            'quantity'=>10,
            'expire_date'=>'2022-04-01',
            'purchase_date'=>'2022-02-15',
            'total_cost'=>1000,
            'quantity_received'=>10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
        ]);

        DB::table('purchase_items')->insert([
            'purchase_id'=>2,
            'product_id'=>1,
            'warehouse_id'=>1,
            'supplier_id'=>1,
            'previous_average_cost'=>10,
            'purchase_cost'=>100,
            'quantity'=>10,
            'expire_date'=>'2022-04-01',
            'purchase_date'=>'2022-02-15',
            'total_cost'=>1000,
            'quantity_received'=>10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
        ]);
        DB::table('purchase_items')->insert([
            'purchase_id'=>3,
            'product_id'=>1,
            'warehouse_id'=>1,
            'supplier_id'=>1,
            'previous_average_cost'=>20,
            'purchase_cost'=>200,
            'quantity'=>20,
            'expire_date'=>'2022-04-01',
            'purchase_date'=>'2022-02-15',
            'total_cost'=>2000,
            'quantity_received'=>10,
            'supplier_part_no'=>5,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
        ]);
    }
}
