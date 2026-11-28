<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which model vendors this installation may use, and the global on/off switch.
 *
 * Keys are stored encrypted (see AiProvider::$casts) so a database dump does
 * not leak them; only suadmin can write them, gated by ai-provider-edit.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_providers', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 40)->unique();        // anthropic | openai | gemini | grok
            $table->string('name');
            $table->string('driver', 40);               // anthropic | openai_compatible | gemini
            $table->boolean('is_enabled')->default(false);
            $table->text('api_key')->nullable();        // encrypted at rest
            $table->string('base_url')->nullable();     // overrides the driver default
            $table->string('default_model', 80)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('ai_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key', 60)->unique();        // ai_enabled | default_provider
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // A skill may pin a vendor; null means "use whichever is the default".
        Schema::table('ai_skill_versions', function (Blueprint $table): void {
            $table->string('provider_key', 40)->nullable();
        });

        // Cost and usage are only comparable when the vendor is recorded too.
        Schema::table('ai_requests', function (Blueprint $table): void {
            $table->string('provider', 40)->nullable();
        });

        Schema::table('ai_model_prices', function (Blueprint $table): void {
            $table->string('provider', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('ai_model_prices', fn (Blueprint $t) => $t->dropColumn('provider'));
        Schema::table('ai_requests', fn (Blueprint $t) => $t->dropColumn('provider'));
        Schema::table('ai_skill_versions', fn (Blueprint $t) => $t->dropColumn('provider_key'));
        Schema::dropIfExists('ai_settings');
        Schema::dropIfExists('ai_providers');
    }
};
