<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * One row per call to the model. Every AI feature writes here, so cost and
 * usage are measured rather than estimated.
 *
 * cache_read_tokens is the row to watch: if it stays zero, prompt caching is
 * not working and input is costing roughly ten times what it should.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_requests', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('feature', 100);
            $table->foreignId('ai_skill_id')->nullable()->constrained('ai_skills')->nullOnDelete();
            $table->foreignId('ai_skill_version_id')->nullable()->constrained('ai_skill_versions')->nullOnDelete();
            $table->unsignedBigInteger('user_id')->nullable();

            // what the call was about, e.g. a product row
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();

            $table->string('model', 60);
            $table->string('effort', 20)->nullable();

            $table->unsignedInteger('input_tokens')->default(0);
            $table->unsignedInteger('output_tokens')->default(0);
            $table->unsignedInteger('cache_read_tokens')->default(0);
            $table->unsignedInteger('cache_creation_tokens')->default(0);
            $table->decimal('cost_usd', 12, 6)->default(0);

            $table->unsignedInteger('latency_ms')->nullable();
            $table->string('status', 20);                  // success | refused | failed
            $table->string('stop_reason', 40)->nullable();
            $table->string('error_code', 80)->nullable();
            $table->text('error_message')->nullable();

            $table->timestamps();

            $table->index(['feature', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['model', 'created_at']);
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_requests');
    }
};
