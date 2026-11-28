<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->boolean('shipping_charge_disable')->default(false)->after('dhaka_outside');
        });
    }

    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->dropColumn('shipping_charge_disable');
        });
    }
};
