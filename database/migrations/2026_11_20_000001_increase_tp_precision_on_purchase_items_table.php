<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Box / strip prices are entered with two decimals, so the per-unit TP they
     * derive from needs the extra precision to keep the line amount exact
     * (e.g. 1234.56 per box of 250 units => 4.938240 per unit).
     */
    public function up(): void
    {
        if (! Schema::hasColumn('purchase_items', 'tp')) {
            return;
        }

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->decimal('tp', 15, 6)->default(0)->comment('Unit trade price')->change();
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('purchase_items', 'tp')) {
            return;
        }

        Schema::table('purchase_items', function (Blueprint $table) {
            $table->decimal('tp', 15, 2)->default(0)->comment('Unit trade price')->change();
        });
    }
};
