<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseRuturnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchase_returns')->insert([
            'purchase_id' =>1,
            'supplier_id' =>1,
            'biller_id' =>1,
            'warehouse_id' =>1,
            
            'total_qty' =>10,
            'total_amount' =>1024,
            'purchase_return_date' =>'2022-01-03',
            'purchase_return_note' =>'hsiudhikudhfiushkjsdhfisuhfi sadfkjsf',

            'payment_term' =>'kdjshfkdsjhfksfjh',
            'payment_gateway' =>'Cash',
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('purchase_returns')->insert([
            'purchase_id' =>2,
            'supplier_id' =>1,
            'biller_id' =>1,
            'warehouse_id' =>1,
           
            'total_qty' =>5,
            'total_amount' =>1024,
            'purchase_return_date' =>'2022-01-03',
            'purchase_return_note' =>'hsiudhikudhfiushkjsdhfisuhfi sadfkjsf',

            'payment_term' =>'kdjshfkdsjhfksfjh',
            'payment_gateway' =>'Bank',
            'transaction_id' =>'483563s665366',
            'created_by' => 1,
            'updated_by' => 1,
        ]);

    }
}
