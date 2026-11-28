<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tables in wholesale_database that had the legacy second-site `status_2` column.
     *
     * @var array<int, string>
     */
    private const TABLES = [
        'brands',
        'categories',
        'combo_products',
        'group_products',
        'products',
    ];

    public function up(): void
    {
        foreach (self::TABLES as $tableName) {
            if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'status_2')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropColumn('status_2');
                });
            }
        }
    }

    public function down(): void
    {
        foreach (self::TABLES as $tableName) {
            if (Schema::hasTable($tableName) && ! Schema::hasColumn($tableName, 'status_2')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->boolean('status_2')->default(0);
                });
            }
        }
    }
};
