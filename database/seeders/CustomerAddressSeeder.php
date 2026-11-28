<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customer_addresses')->insert([
            'customer_id' => 1,
            'supplier_id' => NULL,
            'name' => 'Abul',
            'email' => 'abul@email.com',
            'phone' => '0192283737',
            'address' => 'Dhaka',
            'division_id' => 1,
            'district_id' => 1,
            'area_id' => 1,
            'zip' => 2200,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customer_addresses')->insert([
            'customer_id' => 2,
            'supplier_id' => NULL,
            'name' => 'Jahid',
            'email' => 'jahid@gmail.com',
            'phone' => '01674428890',
            'address' => 'Chuadanga, Damurhudha',
            'division_id' => 1,
            'district_id' => 1,
            'area_id' => 1,
            'zip' => 7200,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customer_addresses')->insert([
            'customer_id' => 3,
            'supplier_id' => NULL,
            'name' => 'Hasem',
            'email' => 'hasem@gmail.com',
            'phone' => '01674428890',
            'address' => 'Dhaka, Danmondi',
            'division_id' => 1,
            'district_id' => 1,
            'area_id' => 1,
            'zip' => 7200,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
    }
}
