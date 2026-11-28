<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxRateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('tax_rates')->insert([
            'name' => 'Jahid',
            'code' => 'JAHID12345',
            'rate' => 10,
            'type' => 'Paid',
        ]);
        DB::table('tax_rates')->insert([
            'name' => 'Jahidul',
            'code' => 'JAHIDUL12345',
            'rate' => 10,
            'type' => 'UnPaid',
        ]);
        DB::table('tax_rates')->insert([
            'name' => 'Jahidul Islam',
            'code' => 'JAHIDULISLAM',
            'rate' => 10,
            'type' => 'Pending',
        ]);
    }
}
