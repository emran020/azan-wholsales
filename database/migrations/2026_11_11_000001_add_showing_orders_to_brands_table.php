<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->integer('showing_order_sa')->nullable()->after('feature_for');
            $table->integer('showing_order_eur')->nullable()->after('showing_order_sa');
        });
    }

    public function down(): void
    {
        Schema::table('brands', function (Blueprint $table) {
            $table->dropColumn(['showing_order_sa', 'showing_order_eur']);
        });
    }
};
