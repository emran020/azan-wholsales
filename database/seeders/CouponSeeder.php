<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CouponSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-02',
            'expired_date'=>'2022-11-20',
            'coupon_type'=>'flate',
            'value'=>10,
            'max_use'=>5,
         ]);
         DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-03',
            'expired_date'=>'2022-10-20',
            'coupon_type'=>'percentage',
            'value'=>5,
            'max_use'=>5,
         ]);
         DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-05',
            'expired_date'=>'2022-12-20',
            'coupon_type'=>'flate',
            'value'=>30,
            'max_use'=>5,
         ]);
         DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-02',
            'expired_date'=>'2022-11-20',
            'coupon_type'=>'free shipping',
            'value'=>7,
            'max_use'=>5,
         ]);
         DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-01',
            'expired_date'=>'2021-01-03',
            'coupon_type'=>'flate',
            'value'=>10,
            'max_use'=>5,
         ]);
         DB::table('coupons')->insert([
            'coupon_code'=>Str::random(10),
            'start_date'=>'2021-01-02',
            'expired_date'=>'2022-11-20',
            'coupon_type'=>'flate',
            'value'=>20,
            'max_use'=>5,
         ]);
    }
}
