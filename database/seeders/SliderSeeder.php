<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SliderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('sliders')->insert([
            'title'=>'Slider One',
            'photo'=>'/storage/images//slider/01.png',
            'photo_alt'=>'Slider One',
            'photo_description'=>'Slider One Photo',
            'url'=>'https://www.shutterstock.com/featured-collections/make-impact-301032395',
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('sliders')->insert([
            'title'=>'Slider Two',
            'photo'=>'/storage/images//slider/02.png',
            'photo_alt'=>'Slider Two',
            'photo_description'=>'Slider Two Photo',
            'url'=>'https://www.shutterstock.com/featured-collections/make-impact-301032395',
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('sliders')->insert([
            'title'=>'Slider Three',
            'photo'=>'/storage/images//slider/03.png',
            'photo_alt'=>'Slider Three',
            'photo_description'=>'Slider Three Photo',
            'url'=>'https://www.shutterstock.com/featured-collections/make-impact-301032395',
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('sliders')->insert([
            'title'=>'Slider Four',
            'photo'=>'/storage/images//slider/04.png',
            'photo_alt'=>'Slider Four',
            'photo_description'=>'Slider Four Photo',
            'url'=>'https://www.shutterstock.com/featured-collections/make-impact-301032395',
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
    }
}
