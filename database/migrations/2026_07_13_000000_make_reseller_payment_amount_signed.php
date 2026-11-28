<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(
            'ALTER TABLE reseller_payments MODIFY amount DECIMAL(15, 2) NULL'
        );
    }

    public function down(): void
    {
        DB::statement(
            'ALTER TABLE reseller_payments MODIFY amount DECIMAL(15, 2) UNSIGNED NULL'
        );
    }
};
