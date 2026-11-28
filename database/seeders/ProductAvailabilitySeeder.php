<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductAvailabilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */



    public function run()
    {
        DB::table('product_availabilities')->insert([
            'title'=>'A) Alway in Stock - Ships Immediately',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'B) Usually in Stock - Ships within 24 Hours',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'C) Usually in Stock - Ships within 1-2 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'D) Usually in Stock - Ships within 5-10 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'E) Usually in Stock - Ships within 10-15 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'F) Usually in Stock - Ships within 10-20 Days',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
        DB::table('product_availabilities')->insert([
            'title'=>'G) Usually in Stock - Ships within 30 Days +',
            'status'=>1,
            'created_by'=>1,
            'updated_by'=>1,
        ]);
    }
}
