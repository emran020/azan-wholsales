<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Ai\AiSkill;
use App\Repositories\Contracts\AiSkillRepositoryInterface;
use App\Services\Ai\ProductDescriptionPolicy;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PublishProductDescriptionPolicy extends Command
{
    protected $signature = 'ai:description-policy {--publish : Publish new versions; otherwise preview only}';
    protected $description = 'Append factuality rules to description skills, preserving provider settings and old versions';

    public function handle(AiSkillRepositoryInterface $skills, ProductDescriptionPolicy $policy): int
    {
        foreach (['product.description', 'product.short_description'] as $key) {
            DB::transaction(function () use ($key, $skills, $policy) {
                AiSkill::where('key', $key)->lockForUpdate()->first();
                $current = $skills->publishedVersion($key);
                if (!$current) {
                    $this->warn("{$key}: no published version; skipped.");
                    return;
                }
                if (str_contains($current->system_prompt, trim($policy->instructions()))) {
                    $this->info("{$key}: already updated (v{$current->version}).");
                    return;
                }
                if (!$this->option('publish')) {
                    $this->line("{$key}: would append factuality rules to v{$current->version}.");
                    return;
                }
                $data = $current->only(['provider_key', 'model', 'effort', 'max_tokens', 'output_schema', 'guardrails']);
                $data['system_prompt'] = $policy->writingPrompt($current->system_prompt);
                $version = $skills->addVersion($current->ai_skill_id, $data);
                $skills->publishVersion($version->id);
                $this->info("{$key}: published v{$version->version}; previous v{$current->version} retained.");
            });
        }
        return self::SUCCESS;
    }
}
