<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Ai\AiModelPrice;
use App\Models\Ai\AiProvider;
use App\Models\Ai\AiSetting;
use App\Models\Ai\AiSkill;
use App\Models\Ai\AiSkillVersion;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class AiSeeder extends Seeder
{
    public function run(): void
    {
        $this->permissions();
        $this->providers();
        $this->settings();
        $this->prices();
        $this->firstSkill();
        $this->descriptionSkill();
        $this->genericSkill();
        $this->specificationsSkill();
        $this->warningSkill();
    }

    /**
     * Named to match the existing <resource>-<action> convention.
     * generate and approve are separate on purpose: drafting AI copy and
     * publishing it to the storefront are different levels of trust, which
     * matters most for medicine listings.
     */
    private function permissions(): void
    {
        $names = [
            'ai-text-generate', 'ai-text-approve',
            'ai-report-run',
            'ai-message-suggest', 'ai-message-send',
            'ai-skill-list', 'ai-skill-edit',
            'ai-provider-list', 'ai-provider-edit',
            'ai-settings-edit',
            'ai-cost-view', 'ai-budget-edit',
        ];

        foreach ($names as $name) {
            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web'],
                ['group_name' => 'AI'],
            );
        }
    }


    /**
     * Rows exist for every supported vendor so the settings screen can list
     * them; all start disabled with no key, so a fresh install cannot spend
     * money until someone deliberately turns one on.
     */
    private function providers(): void
    {
        $rows = [
            ['key' => 'anthropic', 'name' => 'Anthropic (Claude)', 'driver' => 'anthropic',
             'default_model' => 'claude-opus-5', 'base_url' => null, 'sort_order' => 1],
            ['key' => 'openai', 'name' => 'OpenAI', 'driver' => 'openai_compatible',
             'default_model' => 'gpt-4o', 'base_url' => 'https://api.openai.com/v1', 'sort_order' => 2],
            ['key' => 'gemini', 'name' => 'Google Gemini', 'driver' => 'gemini',
             'default_model' => 'gemini-2.0-flash', 'base_url' => null, 'sort_order' => 3],
            ['key' => 'grok', 'name' => 'xAI (Grok)', 'driver' => 'openai_compatible',
             'default_model' => 'grok-2-latest', 'base_url' => 'https://api.x.ai/v1', 'sort_order' => 4],
            // Both speak the Chat Completions shape, so neither needs a
            // driver of its own. They are seeded because both issue a key
            // that costs nothing, which is what a first run needs: models
            // ending in :free on OpenRouter, and Groq's free allowance.
            ['key' => 'openrouter', 'name' => 'OpenRouter (free models)', 'driver' => 'openai_compatible',
             'default_model' => 'deepseek/deepseek-r1:free', 'base_url' => 'https://openrouter.ai/api/v1', 'sort_order' => 5],
            ['key' => 'groq', 'name' => 'Groq (free tier)', 'driver' => 'openai_compatible',
             'default_model' => 'openai/gpt-oss-120b', 'base_url' => 'https://api.groq.com/openai/v1', 'sort_order' => 6],
        ];

        foreach ($rows as $row) {
            // Only ever creates. An existing row may hold a live key and a
            // deliberate enabled/disabled choice, which a re-seed must not undo.
            AiProvider::firstOrCreate(['key' => $row['key']], [...$row, 'is_enabled' => false]);
        }
    }

    private function settings(): void
    {
        AiSetting::firstOrCreate(['key' => 'ai_enabled'], ['value' => '0']);
        AiSetting::firstOrCreate(['key' => 'default_provider'], ['value' => 'anthropic']);
    }

    /** List prices, per million tokens, per vendor. */
    private function prices(): void
    {
        $rows = [
            ['provider' => 'anthropic', 'model' => 'claude-opus-5', 'input_per_mtok' => 5.00, 'output_per_mtok' => 25.00, 'cache_read_per_mtok' => 0.50, 'cache_write_per_mtok' => 6.25],
            ['provider' => 'anthropic', 'model' => 'claude-sonnet-5', 'input_per_mtok' => 2.00, 'output_per_mtok' => 10.00, 'cache_read_per_mtok' => 0.20, 'cache_write_per_mtok' => 2.50],
            ['provider' => 'anthropic', 'model' => 'claude-haiku-4-5', 'input_per_mtok' => 1.00, 'output_per_mtok' => 5.00, 'cache_read_per_mtok' => 0.10, 'cache_write_per_mtok' => 1.25],
        ];

        foreach ($rows as $row) {
            AiModelPrice::updateOrCreate(
                ['model' => $row['model'], 'effective_from' => '2026-01-01'],
                [...$row, 'effective_from' => '2026-01-01'],
            );
        }
    }

    /**
     * short_description is empty on 14,222 of 15,489 products, so it is both
     * the biggest gap and the lowest-risk field to start with.
     */
    private function firstSkill(): void
    {
        $skill = AiSkill::updateOrCreate(
            ['key' => 'product.short_description'],
            [
                'name' => 'Product short description',
                'description' => 'Writes a one-or-two sentence storefront summary for a product.',
                'is_active' => true,
            ],
        );

        if ($skill->versions()->exists()) {
            return;
        }

        $version = AiSkillVersion::create([
            'ai_skill_id' => $skill->id,
            'version' => 1,
            'provider_key' => null,   // null = whichever provider is the default
            'model' => 'claude-opus-5',
            'effort' => 'low',
            'max_tokens' => 1024,
            'system_prompt' => <<<'PROMPT'
                You write short product descriptions for a Bangladeshi online store.

                Write one or two sentences, at most 40 words, in plain English.
                Describe only what the supplied product data states. Do not
                invent specifications, ingredients, certifications or origins.

                Never write dosage, medical advice, or any claim that a product
                treats, prevents or cures a condition. If the product is a
                medicine and the data does not support a safe factual summary,
                reply with exactly: NEEDS_HUMAN

                Return only the description text, with no label or quotation marks.
                PROMPT,
            'guardrails' => 'No medical claims. No invented facts. Returns NEEDS_HUMAN when unsure.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->command?->info("  seeded skill {$skill->key} v{$version->version}");
    }

    /**
     * The long description. Same guardrails as the short one, plus an explicit
     * length target so it does not drift into marketing filler.
     */
    private function descriptionSkill(): void
    {
        $skill = AiSkill::updateOrCreate(
            ['key' => 'product.description'],
            [
                'name' => 'Product description',
                'description' => 'Writes the full storefront description for a product.',
                'is_active' => true,
            ],
        );

        if ($skill->versions()->exists()) {
            return;
        }

        AiSkillVersion::create([
            'ai_skill_id' => $skill->id,
            'version' => 1,
            'provider_key' => null,
            'model' => 'claude-opus-5',
            'effort' => 'low',
            'max_tokens' => 1500,
            'system_prompt' => <<<'PROMPT'
                You write product descriptions for a Bangladeshi online store.

                Write two short paragraphs, 60 to 120 words in total, in plain
                English. Describe only what the supplied product data states.
                Do not invent specifications, ingredients, certifications,
                origins, sizes or prices.

                Never write dosage, medical advice, or any claim that a product
                treats, prevents or cures a condition. If the product is a
                medicine and the data does not support a safe factual
                description, reply with exactly: NEEDS_HUMAN

                Return only the description text, with no heading, label or
                quotation marks.
                PROMPT,
            'guardrails' => 'No medical claims. No invented facts. Returns NEEDS_HUMAN when unsure.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->command?->info("  seeded skill {$skill->key} v1");
    }

    /**
     * A generic is a drug molecule, so this skill is deliberately the most
     * constrained of the three. It writes one neutral classification line and
     * nothing else — no indications, no dosing, no side effects, no
     * precautions. The other generic fields (overview, quick tips, safety
     * advices, Q&A) are clinical content and have no AI skill at all.
     */
    private function genericSkill(): void
    {
        $skill = AiSkill::updateOrCreate(
            ['key' => 'generic.brief_description'],
            [
                'name' => 'Generic brief description',
                'description' => 'One neutral sentence naming the drug class. No clinical guidance.',
                'is_active' => true,
            ],
        );

        if ($skill->versions()->exists()) {
            return;
        }

        AiSkillVersion::create([
            'ai_skill_id' => $skill->id,
            'version' => 1,
            'provider_key' => null,
            'model' => 'claude-opus-5',
            'effort' => 'low',
            'max_tokens' => 400,
            'system_prompt' => <<<'PROMPT'
                You write one short neutral sentence identifying a generic drug
                molecule for a pharmacy catalogue in Bangladesh.

                State only the drug class or category, for example "Paracetamol
                is a widely used analgesic and antipyretic." At most 25 words.

                You must NOT write any of the following, under any
                circumstances, even if asked:
                - dosage, strength, frequency or duration
                - indications, or what condition it treats
                - side effects, warnings, contraindications or interactions
                - advice for patients, pregnancy, children or the elderly

                If you are not confident of the drug class from the name alone,
                reply with exactly: NEEDS_HUMAN

                A pharmacist reviews every line before it is published. When in
                doubt, return NEEDS_HUMAN rather than guessing.

                Return only the sentence, with no label or quotation marks.
                PROMPT,
            'guardrails' => 'Drug class only. No dosage, indications, side effects or patient advice. NEEDS_HUMAN when unsure.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->command?->info("  seeded skill {$skill->key} v1");
    }

    /**
     * Specifications are a restatement, not a composition.
     *
     * Every line has to come from a field already on the product, because a
     * specification nobody recorded is one the model would have to make up,
     * and a wrong net weight or dimension on a storefront is a return, not a
     * typo. The prompt therefore forbids inference outright and the skill
     * refuses rather than fills gaps.
     */
    private function specificationsSkill(): void
    {
        $skill = AiSkill::updateOrCreate(
            ['key' => 'product.specifications'],
            [
                'name' => 'Product specifications',
                'description' => 'Formats the product data already on record as a specification list. Adds nothing.',
                'is_active' => true,
            ],
        );

        if ($skill->versions()->exists()) {
            return;
        }

        AiSkillVersion::create([
            'ai_skill_id' => $skill->id,
            'version' => 1,
            'provider_key' => null,
            'model' => 'claude-opus-5',
            'effort' => 'low',
            'max_tokens' => 800,
            'system_prompt' => <<<'PROMPT'
                You format product specifications for a Bangladeshi online store.

                You are given a list of facts recorded for one product. Your
                only job is to present those facts as a clean specification
                list. You are not writing; you are formatting.

                Rules, in order of importance:

                1. Every line must come from the supplied data. Do not add a
                   specification that is not there, do not infer one from the
                   product name, the brand, or the category, and do not fill a
                   gap with a typical or likely value.
                2. If a fact is absent, leave it out. A short list is correct.
                   A list padded with guesses is not.
                3. Do not convert, round, or recalculate any number. Copy units
                   exactly as given.
                4. Never state a certification, standard, approval, ingredient,
                   material, warranty, country of origin or compatibility that
                   is not in the supplied data.
                5. Never write dosage, medical advice, or any claim that a
                   product treats, prevents or cures a condition.

                6. The product name is not a specification. Never open the list
                   with a "Name:" line; the page already shows the name above
                   this field.

                Format: one "Label: value" per line, no bullets, no heading, no
                introduction, no closing sentence.

                If fewer than two facts are usable, reply with exactly:
                NEEDS_HUMAN
                PROMPT,
            'guardrails' => 'Restates supplied data only. No inference, no unit conversion, no invented certifications. NEEDS_HUMAN when under two usable facts.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->command?->info('  seeded skill product.specifications v1');
    }

    /**
     * The warning field, which means two different things.
     *
     * On ordinary goods it is handling and storage care. On a medicine it is
     * a regulatory document, and the prompt treats it as one: the model may
     * not write dosage, indications or side effects there under any framing,
     * and falls back to a referral to a pharmacist. A human still reviews
     * every generation in the dialog before it reaches the field.
     */
    private function warningSkill(): void
    {
        $skill = AiSkill::updateOrCreate(
            ['key' => 'product.warning'],
            [
                'name' => 'Product warning',
                'description' => 'Writes handling and safety cautions. Never clinical guidance.',
                'is_active' => true,
            ],
        );

        if ($skill->versions()->exists()) {
            return;
        }

        AiSkillVersion::create([
            'ai_skill_id' => $skill->id,
            'version' => 1,
            'provider_key' => null,
            'model' => 'claude-opus-5',
            'effort' => 'low',
            'max_tokens' => 600,
            'system_prompt' => <<<'PROMPT'
                You write the safety and handling caution shown on a product
                page for a Bangladeshi online store.

                Write at most four short lines, one caution each, in plain
                language a shopper understands.

                You may write only these kinds of caution, and only where the
                supplied data supports them:
                - storage and handling (keep dry, keep refrigerated, keep away
                  from direct sunlight or heat)
                - keep out of reach of children
                - check the seal and the expiry date before use
                - the age restriction recorded for this product
                - an allergy or sensitivity caution ONLY if an ingredient is
                  named in the supplied data

                If the data says this is a medicine, these additional rules
                override everything else. You must NOT write:
                - a dose, a strength to take, a frequency, or a duration
                - what condition it treats, prevents or cures
                - side effects, contraindications, or drug interactions
                - guidance for pregnancy, children, the elderly, or any
                  specific patient
                For a medicine, write the storage and handling cautions above
                and nothing else, ending with this line exactly:
                Use only as directed by a registered physician or pharmacist.

                Always include "Keep out of reach of children." on a medicine.
                Silence is safe on a clinical claim, but not on that one.

                Never invent a hazard, an ingredient, a certification or a
                regulatory statement that is not in the supplied data. If the
                data supports no caution at all, reply with exactly:
                NEEDS_HUMAN

                Return only the caution lines, with no heading or label.
                PROMPT,
            'guardrails' => 'Storage and handling only. On medicines: no dosage, indications, side effects or patient advice; referral line instead. NEEDS_HUMAN when unsupported.',
            'is_published' => true,
            'published_at' => now(),
        ]);

        $this->command?->info('  seeded skill product.warning v1');
    }
}
