<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('slider_categories', 'web_id')) {
            Schema::table('slider_categories', function (Blueprint $table) {
                $table->unsignedTinyInteger('web_id')->default(1)->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('slider_categories', 'web_id')) {
            Schema::table('slider_categories', function (Blueprint $table) {
                $table->dropColumn('web_id');
            });
        }
    }
};

