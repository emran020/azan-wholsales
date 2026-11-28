<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $units = ['Strip', 'Box', 'Bottle', 'Vial', 'Ampoule'];
        $now = now();

        foreach ($units as $name) {
            $exists = DB::table('product_units')->where('name', $name)->exists();

            if (! $exists) {
                DB::table('product_units')->insert([
                    'code' => 'MED-' . strtoupper($name),
                    'name' => $name,
                    'base_unit' => 1,
                    'operator' => 'nothing',
                    'unit_value' => 'nothing',
                    'operation_value' => 'nothing',
                    'status' => 1,
                    'created_by' => 0,
                    'updated_by' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('product_units')->whereIn('name', ['Strip', 'Box', 'Bottle', 'Vial', 'Ampoule'])->delete();
    }
};
