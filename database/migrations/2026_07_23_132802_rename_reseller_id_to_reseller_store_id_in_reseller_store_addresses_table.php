<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseller_store_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('reseller_store_addresses', 'reseller_id') && !Schema::hasColumn('reseller_store_addresses', 'reseller_store_id')) {
                $table->renameColumn('reseller_id', 'reseller_store_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('reseller_store_addresses', function (Blueprint $table) {
            if (Schema::hasColumn('reseller_store_addresses', 'reseller_store_id') && !Schema::hasColumn('reseller_store_addresses', 'reseller_id')) {
                $table->renameColumn('reseller_store_id', 'reseller_id');
            }
        });
    }
};
