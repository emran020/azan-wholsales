<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE stock_histories MODIFY COLUMN reference_type ENUM('purchase', 'sale', 'transfer', 'adjustment') NOT NULL");
        DB::statement("ALTER TABLE stock_histories MODIFY COLUMN action VARCHAR(50) NOT NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE stock_histories MODIFY COLUMN reference_type ENUM('purchase', 'sale', 'transfer') NOT NULL");
        DB::statement("ALTER TABLE stock_histories MODIFY COLUMN action ENUM('pending', 'complete', 'cancelled') NOT NULL");
    }
};
