<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuotationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
            DB::table('quotations')->insert([
                'biller_id'=> 1,
                'supplier_id' =>1,
                'customer_id' =>1,
                'warehouse_id' =>1,
                'supplier_type' =>1,
                'name' =>"Hasan Sekh",
                'email' =>"Hasan@email.com",
                'phone' =>"01617363799",
                'company' =>"Dhaka Bangladesh",
                'reference_no' =>'SALE6009',
                'sale_status' => 'Complete',
                'grand_total' => 1000,
                'payment_status'=>'Paid',
                'address' =>"Dhaka",
                'note' =>"Nice",
                'payment_getway' =>"Bkash",
                'subtotal_amount' =>1024,
                'taxes_value' =>"200",
                'tax_rate_id' =>1,
                'shipping_type' =>"Cash On Delivery",
                'discount_amount' =>150,
                'total_amount' =>3000,
                'product_order_publish' =>1,
                'process_by' =>1,
                'created_by' => 1,
                'updated_by' => 1,
                'status' => 0,
            ]);

            DB::table('quotations')->insert([
                'biller_id'=> 1,
                'supplier_id' =>1,
                'customer_id' =>1,
                'warehouse_id' =>2,
                'supplier_type' =>1,
                'name' =>"Hamid Sekh",
                'email' =>"Hamid@email.com",
                'phone' =>"01517363799",
                'company' =>"Dhaka Bangladesh",
                'reference_no' =>'SALE6009',
                'sale_status' => 'Complete',
                'grand_total' => 1000,
                'payment_status'=>'Paid',
                'address' =>"Dhaka",
                'note' =>"Nice",
                'payment_getway' =>"Bkash",
                'subtotal_amount' =>1024,
                'taxes_value' =>"200",
                'tax_rate_id' =>1,
                'shipping_type' =>"Cash On Delivery",
                'discount_amount' =>150,
                'total_amount' =>3000,
                'product_order_publish' =>1,
                'process_by' =>1,
                'created_by' => 1,
                'updated_by' => 1,
                'status' => 0,
            ]);
        }
        
}