<?php

namespace Database\Seeders;


use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('customers')->insert([
            'name' => 'Abul',
            'email' => 'abul@gmail.com',
            'phone' => '017123333',
            'social_id' => 'google.com',
            'social_type' => 'google',
            'date_of_birth' => '12-15-2201',
            'email_verified_at' => now(),
            'password' => Hash::make('123456'),
            'remember_token' => Str::random(10),
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customers')->insert([
            'name' => 'Jahidul Islam',
            'email' => 'jahid@gmail.com',
            'phone' => '01908222272',
            'social_id' => 'google.com',
            'social_type' => 'google',
            'date_of_birth' => '12-12-1996',
            'email_verified_at' => now(),
            'password' => Hash::make('12345678'),
            'remember_token' => Str::random(10),
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customers')->insert([
            'name' => 'Hasem',
            'email' => 'hasem@gmail.com',
            'phone' => '01674428890',
            'social_id' => 'facebook.com',
            'social_type' => 'facebook',
            'date_of_birth' => '11-15-2201',
            'email_verified_at' => now(),
            'password' => Hash::make('123456789'),
            'remember_token' => Str::random(10),
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);
        DB::table('customers')->insert([
            'name' => 'Bappa',
            'email' => 'bappa@gmail.com',
            'phone' => '01745878754',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 1,

        ]);

    }
}
