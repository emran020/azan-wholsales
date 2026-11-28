<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteUriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>11,
            'slug' => 'Mens-Clothing-11',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>12,
            'slug' => 'Men-Health-&-Beauty-12',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>13,
            'slug' => 'Mens-Hair-Care-13',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>14,
            'slug' => 'Face-11',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>15,
            'slug' => 'Eye-12',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'category',
            'table_id' =>16,
            'slug' => 'Nails-13',
            'meta_title' => 'category title',
            'meta_keyword' => 'category keyword',
            'meta_description' => 'category description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'brand',
            'table_id' =>1,
            'slug' => '3DAMO-1',
            'meta_title' => 'brand title',
            'meta_keyword' => 'brand keyword',
            'meta_description' => 'brand description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'brand',
            'table_id' =>2,
            'slug' => '3W-CLINIC-2',
            'meta_title' => 'brand title',
            'meta_keyword' => 'brand keyword',
            'meta_description' => 'brand description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'brand',
            'table_id' =>3,
            'slug' => '4711-3',
            'meta_title' => 'brand title',
            'meta_keyword' => 'brand keyword',
            'meta_description' => 'brand description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'brand',
            'table_id' =>4,
            'slug' => '4K-PLUS-4',
            'meta_title' => 'brand title',
            'meta_keyword' => 'brand keyword',
            'meta_description' => 'brand description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'brand',
            'table_id' =>5,
            'slug' => 'ACTIKID-5',
            'meta_title' => 'brand title',
            'meta_keyword' => 'brand keyword',
            'meta_description' => 'brand description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>1,
            'slug' => 'wet-n-wild-megalast-lip-color-sugar-plum-fairy',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>2,
            'slug' => 'jordana-matte-lipstick',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>3,
            'slug' => 'wet-n-wild-mega-last-liquid-catsuit-matte-lipstick',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>4,
            'slug' => 'loreal-paris-color-riche-satin-lipstick',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>5,
            'slug' => 'wet-n-wild-megalast-lip-color',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>6,
            'slug' => 'loreal-color-riche-matte-addiction-lipstick',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>7,
            'slug' => 'mac-matte-lipstick',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>8,
            'slug' => 'milani-amore-matte-lip-creme',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>9,
            'slug' => 'milani-amore-matte-lip-creme',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>10,
            'slug' => 'Lipstick-10',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 2,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>11,
            'slug' => 'cetaphil-baby-daily-lotion-with-organic-calendula-198ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>12,
            'slug' => 'sainsburys-little-ones-sensitive-baby-lotion-300ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);

        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>13,
            'slug' => 'aveeno-baby-daily-moisture-lotion-fragrance-free-2-pack',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>14,
            'slug' => 'eucerin-baby-lotion-400ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>15,
            'slug' => 'mothercare-all-we-know-baby-lotion-300ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>16,
            'slug' => 'burts-bees-baby-nourishing-lotion-original-170ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>17,
            'slug' => 'cetaphil-baby-gentle-wash-230ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>18,
            'slug' => 'superdrug-my-little-star-baby-lotion-300ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>19,
            'slug' => 'asda-little-angels-baby-lotion-500ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
        DB::table('site_uris')->insert([
            'publish' => 1,
            'table' => 'product',
            'table_id' =>20,
            'slug' => 'aveeno-baby-daily-moisture-lotion-532ml',
            'meta_title' => 'product title',
            'meta_keyword' => 'product keyword',
            'meta_description' => 'product description',
            'product_type' => 1,
            'created_by' => 1,
            'updated_by' => 1,
        ]);
    }
}
