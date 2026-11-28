<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('category_generic')) {
            return;
        }

        Schema::create('category_generic', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('generic_id');
            $table->timestamps();

            $table->unique(['category_id', 'generic_id'], 'category_generic_unique');
            $table->index(['generic_id', 'category_id'], 'category_generic_generic_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('category_generic');
    }
};
