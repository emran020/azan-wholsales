<?php

declare(strict_types=1);

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAiSkillVersionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ai-skill-edit') ?? false;
    }

    /**
     * Model is a dropdown of what the chosen provider offers, plus a
     * "Custom…" entry for one released since that list was refreshed.
     * Resolve the two into a single model id before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('model') === '__custom__') {
            $this->merge(['model' => trim((string) $this->input('custom_model'))]);
        }

        $this->request->remove('custom_model');
    }

    public function rules(): array
    {
        return [
            'system_prompt' => ['required', 'string', 'min:20', 'max:50000'],
            'model' => ['required', 'string', 'max:80'],
            'provider_key' => ['nullable', 'string', Rule::exists('ai_providers', 'key')],
            'effort' => ['nullable', Rule::in(['low', 'medium', 'high', 'xhigh', 'max'])],
            'max_tokens' => ['required', 'integer', 'min:64', 'max:128000'],
            'guardrails' => ['nullable', 'string', 'max:2000'],
            'publish' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'system_prompt.min' => 'A system prompt this short is almost certainly a mistake.',
            'provider_key.exists' => 'That provider does not exist.',
        ];
    }
}
