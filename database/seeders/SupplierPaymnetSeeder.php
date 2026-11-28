<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierPaymnetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('supplier_payments')->insert([
            'supplier_id' =>1,
            'payment_amount' =>1000,
            'payment_date' =>'2022-02-15',
            'payment_type' =>'Cash',
            'comments'=>'sfsfsfsfsf',
            'status' => 0,
            
        ]);

        DB::table('supplier_payments')->insert([
            'supplier_id' =>2,
            'payment_amount' =>1000,
            'payment_date' =>'2022-02-15',
            'payment_type' =>'Cash',
            'comments'=>'sfsfsfsfsf',
            'status' => 0,
            
        ]);
    }
}
