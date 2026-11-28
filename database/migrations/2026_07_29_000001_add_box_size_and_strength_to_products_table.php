<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->unsignedSmallInteger('box_size')->nullable()->after('pack_size');
            $table->string('strength', 100)->nullable()->after('box_size');
            $table->boolean('preorder_enabled')->default(false)->after('strength');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropColumn(['box_size', 'strength']);
        });
    }
};
