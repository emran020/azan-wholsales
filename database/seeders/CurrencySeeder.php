<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('currencies')->insert([
            'code' => '123',
            'currency_name' => 'USD',
            'exchange_rate' => 100,
            'auto_update' => 1,
            'symbol' => '$$$',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

        DB::table('currencies')->insert([
            'code' => '123',
            'currency_name' => 'BDT',
            'exchange_rate' => 100,
            'auto_update' => 0,
            'symbol' => '৳',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

        DB::table('currencies')->insert([
            'code' => '123',
            'currency_name' => 'Euro',
            'exchange_rate' => 100,
            'auto_update' => 1,
            'symbol' => '€',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
    }
}
