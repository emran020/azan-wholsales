<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->integer('dhaka_inside')->nullable()->after('store_address');
            $table->integer('dhaka_outside')->nullable()->after('dhaka_inside');
        });
    }

    public function down(): void
    {
        Schema::table('reseller_stores', function (Blueprint $table) {
            $table->dropColumn(['dhaka_inside', 'dhaka_outside']);
        });
    }
};
