<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WarehouseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('warehouses')->insert([
            'name' => 'Eurasia',
            'type' => 'retailer',
            'address' => 'Model Town, Kerarigong, Dhaka',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('warehouses')->insert([
            'name' => 'Azan',
            'type' => 'wholesaler',
            'address' => 'Model Town, Kerarigong, Dhaka',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('warehouses')->insert([
            'name' => 'SK Eurasia',
            'type' => 'shop',
            'address' => 'Model Town, Kerarigong, Dhaka',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('warehouses')->insert([
            'name' => 'DNCC Eurasia',
            'type' => 'shop',
            'address' => 'Model Town, Kerarigong, Dhaka',
            'status' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
