<?php

declare(strict_types=1);

namespace App\Http\Requests\Ai;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAiProviderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('ai-provider-edit') ?? false;
    }

    /**
     * The model field is a dropdown of what the vendor offers, plus a
     * "Custom…" entry for a model released since the list was last
     * refreshed. Choosing it submits the sentinel, and the typed id arrives
     * alongside; resolve the two into one value before validation so the
     * rest of the stack only ever sees a model id.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('default_model') === '__custom__') {
            $this->merge(['default_model' => trim((string) $this->input('custom_model'))]);
        }

        $this->request->remove('custom_model');
    }

    public function rules(): array
    {
        return [
            // Nullable on purpose: the form never renders the stored key, so
            // a blank field means "leave it alone", not "clear it".
            'api_key' => ['nullable', 'string', 'max:500'],
            'base_url' => ['nullable', 'url', 'max:255'],
            'default_model' => ['nullable', 'string', 'max:80'],
        ];
    }

    public function messages(): array
    {
        return [
            'base_url.url' => 'Base URL must be a full URL, e.g. https://api.openai.com/v1',
            'default_model.max' => 'That model id is longer than the 80 characters the column holds.',
        ];
    }
}
