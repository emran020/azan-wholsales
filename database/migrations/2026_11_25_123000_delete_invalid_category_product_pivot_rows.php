<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const MIN_EXCLUSIVE_ID = 270070;
    private const MAX_INCLUSIVE_ID = 416000;
    private const CHUNK_SIZE = 10000;

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('category_product')) {
            return;
        }

        do {
            $deleted = DB::table('category_product')
                ->where('id', '>', self::MIN_EXCLUSIVE_ID)
                ->where('id', '<=', self::MAX_INCLUSIVE_ID)
                ->orderBy('id')
                ->limit(self::CHUNK_SIZE)
                ->delete();
        } while ($deleted > 0);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Irreversible data cleanup
    }
};

