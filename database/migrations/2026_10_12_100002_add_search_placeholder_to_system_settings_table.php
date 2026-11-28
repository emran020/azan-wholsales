<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Text shown in the storefront's product search box. Only the
     * Saverspharma tab edits it for now; saversapi serves it through
     * /system-setting.
     */
    public function up(): void
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->string('search_placeholder')->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropColumn('search_placeholder');
        });
    }
};
