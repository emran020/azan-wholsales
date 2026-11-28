<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductUnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'Pieces',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'KG',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'Litre',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'Gram',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'Bundle',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
        DB::table('product_units')->insert([
            'code' =>'1234',
            'name' =>'Dozens',
            'base_unit' =>1,
            'operator' =>'nothing',
            'unit_value' =>'nothing',
            'operation_value' =>'nothing',
            'status' =>1,
            'created_by' =>1,
            'updated_by' =>1,
        ]);
    }
}
