<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('resellers', 'packet_size_id')) {
            Schema::table('resellers', function (Blueprint $table) {
                $table->unsignedBigInteger('packet_size_id')->nullable()->default(2)->after('is_percentage');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('resellers', 'packet_size_id')) {
            Schema::table('resellers', function (Blueprint $table) {
                $table->dropColumn('packet_size_id');
            });
        }
    }
};

