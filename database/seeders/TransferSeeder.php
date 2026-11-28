<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TransferSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('transfers')->insert([
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'note'=>'sfsdfsdfsdfsdfsdfsdfs note',
            'date'=>"2022-01-05",
            'quantity'=>10,
            'attachment'=>"jahid.pdf",
            'reference_no'=>"kjldjfgd123",
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
        DB::table('transfers')->insert([
            'warehouse_id'=>1,
            'to_warehouse_id'=>2,
            'note'=>'sfsdfsdfsdfsdfsdfsdfs note',
            'date'=>"2022-01-05",
            'quantity'=>10,
            'attachment'=>"jahid.pdf",
            'reference_no'=>"5456kjldjfgd123",
            'status'=>1,
            'updated_by'=>1,
            'created_by'=>1,
        ]);
    }
}
