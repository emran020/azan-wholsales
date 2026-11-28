<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CustomerGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customer_groups')->insert([
            'name' => 'Distributor',
            'percent' => 15,
            'discount' => 10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

        DB::table('customer_groups')->insert([
            'name' => 'General',
            'percent' => 15,
            'discount' => 10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

        DB::table('customer_groups')->insert([
            'name' => 'New Customer',
            'percent' => 15,
            'discount' => 10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

        DB::table('customer_groups')->insert([
            'name' => 'Reseller',
            'percent' => 15,
            'discount' => 10,
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
    }
}
