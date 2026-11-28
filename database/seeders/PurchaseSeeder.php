<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('purchases')->insert([
            'purchase_date' =>'2022-02-15',
            'supplier_id' =>1,
            'warehouse_id' =>1,
            'biller_id' =>1,
            'purchase_order_publish'=>1,
            'note' =>"Nice",
            'reference_no' =>'SALE6009',
            'attachment' =>"Nice",
            'payment_term' =>"Lorem",
            'payment_gateway' =>"Bkash",
            'transaction_id' =>"0122",
            'payment_status'=>1,
            'total_qty' =>1024,
            'total_amount' =>3000,
            'paid' =>3000,
            'due' =>0000,
            'due_date' =>'2022-02-20',
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
            
        ]);

        DB::table('purchases')->insert([
            'purchase_date' =>'2022-02-14',
            'supplier_id' =>1,
            'warehouse_id' =>1,
            'biller_id' =>1,
            'purchase_order_publish'=>1,
            'note' =>"Nice",
            'reference_no' =>'SALE6009',
            'attachment' =>"Nice",
            'payment_term' =>"Lorem",
            'payment_gateway' =>"Bank",
            'transaction_id' =>"0122",
            'payment_status'=>1,
            'total_qty' =>1024,
            'total_amount' =>4000,
            'paid' =>3000,
            'due' =>1000,
            'due_date' =>'2022-02-19',
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
            
        ]);
        DB::table('purchases')->insert([
            'purchase_date' =>'2022-02-13',
            'supplier_id' =>1,
            'warehouse_id' =>1,
            'biller_id' =>1,
            'purchase_order_publish'=>1,
            'note' =>"Nice",
            'reference_no' =>'SALE6009',
            'attachment' =>"Nice",
            'payment_term' =>"Lorem",
            'payment_gateway' =>"Nagad",
            'transaction_id' =>"0122",
            'payment_status'=>1,
            'total_qty' =>1024,
            'total_amount' =>6000,
            'paid' =>3000,
            'due' =>3000,
            'due_date' =>'2022-02-20',
            'process_by' =>1,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,
            
        ]);
    }
}
