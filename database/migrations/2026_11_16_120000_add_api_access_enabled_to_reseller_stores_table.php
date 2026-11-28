<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            if (!Schema::hasColumn('reseller_stores', 'api_access_enabled')) {
                $table->boolean('api_access_enabled')->default(true)->after('is_api_enabled');
            }
            if (!Schema::hasColumn('reseller_stores', 'products_api_access_enabled')) {
                $table->boolean('products_api_access_enabled')->default(true)->after('api_access_enabled');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            if (Schema::hasColumn('reseller_stores', 'products_api_access_enabled')) {
                $table->dropColumn('products_api_access_enabled');
            }
            if (Schema::hasColumn('reseller_stores', 'api_access_enabled')) {
                $table->dropColumn('api_access_enabled');
            }
        });
    }
};
