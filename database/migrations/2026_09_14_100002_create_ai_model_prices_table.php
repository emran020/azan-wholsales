<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Per-million-token prices, in the database so a price change is a settings
 * edit rather than a deploy. ai_requests.cost_usd is computed from whichever
 * row was effective when the call was made.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_model_prices', function (Blueprint $table): void {
            $table->id();
            $table->string('model', 60);
            $table->decimal('input_per_mtok', 10, 4);
            $table->decimal('output_per_mtok', 10, 4);
            $table->decimal('cache_read_per_mtok', 10, 4)->default(0);
            $table->decimal('cache_write_per_mtok', 10, 4)->default(0);
            $table->date('effective_from');
            $table->timestamps();

            $table->unique(['model', 'effective_from']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_model_prices');
    }
};
