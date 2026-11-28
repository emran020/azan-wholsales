<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('system_settings')->insert([
            'logo' => '01.png',
            'logo2' => '02.png',
            'site_name' =>'Eurasia',
            'language' =>'English',
            'warehouse_id' => 1,
            'accounting_method' => 'FIFO',
            'default_currency' => 'Taka',
            'default_tax_rate' => 10,
            'rows_per_page' => 5,
            'version' => '1.0',
            'shipping_inside' =>60,
            'shipping_outside' =>120,
            'free_shipping_inside' =>5000,
            'free_shipping_outside' =>50000,

        ]);
    }
}
