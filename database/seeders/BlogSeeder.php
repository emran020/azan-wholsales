<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('blogs')->insert([
            'title'=> '3DAMO',
            'url' => 'https://www.contentharmony.com/blog/ecommerce-blog-examples/',
            'image' => '/storage/images//blog/04.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);

        DB::table('blogs')->insert([
            'title'=> '3DAMO',
            'url' => 'https://www.contentharmony.com/blog/ecommerce-blog-examples/',
            'image' => '/storage/images//blog/03.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('blogs')->insert([
            'title'=> '3DAMO',
            'url' => 'https://www.contentharmony.com/blog/ecommerce-blog-examples/',
            'image' => '/storage/images//blog/02.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('blogs')->insert([
            'title'=> '3DAMO',
            'url' => 'https://www.contentharmony.com/blog/ecommerce-blog-examples/',
            'image' => '/storage/images//blog/01.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('blogs')->insert([
            'title'=> '3DAMO',
            'url' => 'https://www.contentharmony.com/blog/ecommerce-blog-examples/',
            'image' => '/storage/images//blog/04.png',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
