<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PromoAdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('promo_ads')->insert([
            'name' => 'Jordana Perfect Pressed Powder - 04 Beige',
            'short_description' => 'Jordana Perfect Pressed Powder - 04 Beige
            Made In USA',
            'image' => '/storage/images//offerproduct/01.png',
            'title_image' => '/storage/images//offerproduct/month_care.png',
            'url' => 'jordana-perfect-pressed-powder-04-beige',
            'position_in_row' => 1,
            'position_in_column' => 1,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana Sweet Cream Matte Liquid Lip Color',
            'short_description' => 'Sweetie gives your lips some sugar! Sweet Cream Matte Liquid Lip Color starts as a liquid and melts into a velvety matte finish.',
            'image' => '/storage/images//offerproduct/02.png',
            'title_image' => '/storage/images//offerproduct/month_care.png',
            'url' => 'jordana-sweet-cream-matte-liquid-lip-color',
            'position_in_row' => 1,
            'position_in_column' => 2,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana matte Lipstick',
            'short_description' => 'Jordana matte Lipstick. Jordana matte Lipstick.',
            'image' => '/storage/images//offerproduct/03.png',
            'title_image' =>NUll,
            'url' => 'jordana-matte-lipstick',
            'position_in_row' => 2,
            'position_in_column' => 3,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana matte Lipstick',
            'short_description' => 'Jordana Complete Cover 2-In-1 Concealer & Foundation.',
            'image' => '/storage/images//offerproduct/04.png',
            'title_image' =>NUll,
            'url' => 'jordana-complete-cover-2-in-1-concealer-and-foundation',
            'position_in_row' => 2,
            'position_in_column' => 4,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana Complete Cover 2-In-1 Concealer & Foundation',
            'short_description' => 'Jordana Complete Cover 2-In-1 Concealer & Foundation. Made In U.S.A',
            'image' => '/storage/images//offerproduct/05.png',
            'title_image' =>NUll,
            'url' => 'jordana-perfect-pressed-powder-04-beige',
            'position_in_row' => 2,
            'position_in_column' => 5,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana Sweet Cream Matte Liquid Lip Color',
            'short_description' => 'Sweetie gives your lips some sugar! Sweet Cream Matte Liquid Lip Color starts',
            'image' => '/storage/images//offerproduct/06.png',
            'title_image' =>NUll,
            'url' => 'jordana-powder-blush',
            'position_in_row' => 3,
            'position_in_column' => 6,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana Sweet Cream Matte Liquid Lip Color',
            'short_description' => 'Sweetie gives your lips some sugar! Sweet Cream Matte Liquid Lip Color starts',
            'image' => '/storage/images//offerproduct/07.png',
            'title_image' =>NUll,
            'url' => 'jordana-perfect-pressed-powder-04-beige',
            'position_in_row' => 3,
            'position_in_column' => 7,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('promo_ads')->insert([
            'name' => 'Jordana matte Lipstick',
            'short_description' => 'Jordana matte Lipstick. Jordana matte Lipstick.',
            'image' => '/storage/images//offerproduct/08.png',
            'title_image' =>NUll,
            'url' => 'jordana-matte-lipstick',
            'position_in_row' => 3,
            'position_in_column' => 8,
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
