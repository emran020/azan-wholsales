<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            if (! Schema::hasColumn('brands', 'banner_app')) {
                $table->string('banner_app')->nullable()->after('banner');
            }
            if (! Schema::hasColumn('brands', 'eu_banner')) {
                $table->string('eu_banner')->nullable()->after('banner_app');
            }
            if (! Schema::hasColumn('brands', 'eu_banner_app')) {
                $table->string('eu_banner_app')->nullable()->after('eu_banner');
            }
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $columns = array_values(array_filter(
                ['banner_app', 'eu_banner', 'eu_banner_app'],
                fn (string $column): bool => Schema::hasColumn('brands', $column)
            ));

            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
