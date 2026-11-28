<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A skill is one AI job (generate a product short description, answer a
 * customer message). Its prompt is edited from suadmin rather than deployed.
 *
 * Versions are immutable on purpose: prompt caching matches the system prompt
 * byte-for-byte, so editing a published prompt in place would silently destroy
 * the cache and multiply the input cost. Editing publishes a new version.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_skills', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 100)->unique();   // e.g. product.short_description
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('ai_skill_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('ai_skill_id')->constrained('ai_skills')->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->string('model', 60);
            $table->string('effort', 20)->nullable();       // low | medium | high | xhigh | max
            $table->unsignedInteger('max_tokens')->default(4096);
            $table->longText('system_prompt');              // frozen once published
            $table->json('output_schema')->nullable();      // structured output
            $table->text('guardrails')->nullable();         // human-readable limits
            $table->boolean('is_published')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->unique(['ai_skill_id', 'version']);
            $table->index(['ai_skill_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_skill_versions');
        Schema::dropIfExists('ai_skills');
    }
};
