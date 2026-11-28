<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class NewsleterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('newsleters')->insert([
            'email' => 'a@email.com',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('newsleters')->insert([
            'email' => 'ab@email.com',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('newsleters')->insert([
            'email' => 'abc@email.com',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
        DB::table('newsleters')->insert([
            'email' => 'abcd@email.com',
            'created_by' => 1,
            'updated_by' => 1,
            'status' => 0,

        ]);
    }
}
