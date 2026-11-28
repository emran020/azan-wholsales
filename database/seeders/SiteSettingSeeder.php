<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SiteSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Our Company',
            'status' => 1,
            'slug' => 'our-company',
            'position' => 1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Quick Link',
            'status' => 1,
            'slug' => 'quick-link',
            'position' => 2,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Download Our App',
            'status' => 1,
            'slug' => 'download-our-app',
            'position' => 3,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Contact Us',
            'status' => 1,
            'slug' => 'contact-us',
            'position' => 4,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Follow Us',
            'status' => 1,
            'slug' => 'follow-us',
            'position' => 5,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Accept Payment Options',
            'status' => 1,
            'slug' => 'accept-payment-options',
            'position' => 6,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Contact Us',
            'status' => 1,
            'slug' => 'top-contact-us',
            'position' =>7,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Free Delivery Over Tk 999 For Inside Dhaka & Tk 1999 For Outside Dhaka',
            'status' => 1,
            'slug' => 'free-delivery-over',
            'position' =>8,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Download the app for exclusive offers',
            'status' => 1,
            'slug' => 'download-the-app',
            'position' =>9,
            'created_by' =>1,
            'updated_by' =>1,
        ]);

        DB::table('site_settings')->insert([
            'domain' => 'azan.com',
            'title' => 'Company Logo',
            'status' => 1,
            'slug' => 'company-logo',
            'position' =>10,
            'created_by' =>1,
            'updated_by' =>1,
        ]);


    }
}
