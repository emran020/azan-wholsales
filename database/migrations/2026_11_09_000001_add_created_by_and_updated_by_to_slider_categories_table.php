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
        Schema::table('slider_categories', function (Blueprint $table) {
            if (! Schema::hasColumn('slider_categories', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('status');
            }
            if (! Schema::hasColumn('slider_categories', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('slider_categories', function (Blueprint $table) {
            if (Schema::hasColumn('slider_categories', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
            if (Schema::hasColumn('slider_categories', 'created_by')) {
                $table->dropColumn('created_by');
            }
        });
    }
};
