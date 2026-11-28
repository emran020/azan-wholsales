<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SupplierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('suppliers')->insert([
            'company' => 'Abul & Co.',
            'name' => 'Abul',
            'vat' =>'AWRT2343',
            'gst' =>'12-AB-34',
            'email' => 'abul@email.com',
            'phone' => '011223344',
            'address' => 'Dhaka',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'postal' => '1122',
            'country' =>'Bangladesh',

        ]);

        DB::table('suppliers')->insert([
            'company' => 'Jahid & Co.',
            'name' => 'Jahid',
            'vat' =>'ASDE',
            'gst' =>'12-AB-34',
            'email' => 'jahid@email.com',
            'phone' => '011223344',
            'address' => 'Dhaka',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'postal' => '1122',
            'country' =>'Bangladesh',

        ]);

        DB::table('suppliers')->insert([
            'company' => 'Bappy & Co.',
            'name' => 'Bappy',
            'vat' =>'ASDE',
            'gst' =>'12-AB-34',
            'email' => 'bappy@email.com',
            'phone' => '011223344',
            'address' => 'Dhaka',
            'city' => 'Dhaka',
            'state' => 'Dhaka',
            'postal' => '1122',
            'country' =>'Bangladesh',

        ]);
    }
}
