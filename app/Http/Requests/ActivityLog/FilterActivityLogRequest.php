<?php

declare(strict_types=1);

namespace App\Http\Requests\ActivityLog;

use Illuminate\Foundation\Http\FormRequest;

class FilterActivityLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'log_name'     => ['nullable', 'string', 'max:100'],
            'event'        => ['nullable', 'string', 'max:100'],
            'causer_id'    => ['nullable', 'integer', 'min:1'],
            'subject_type' => ['nullable', 'string', 'max:191'],
            'subject_id'   => ['nullable', 'string', 'max:64'],
            'batch_uuid'   => ['nullable', 'string', 'max:64'],
            'date_from'    => ['nullable', 'date'],
            'date_to'      => ['nullable', 'date'],
            'keyword'      => ['nullable', 'string', 'max:191'],
            'per_page'     => ['nullable', 'integer', 'min:10', 'max:200'],
        ];
    }

    public function filters(): array
    {
        return $this->only([
            'log_name',
            'event',
            'causer_id',
            'subject_type',
            'subject_id',
            'batch_uuid',
            'date_from',
            'date_to',
            'keyword',
        ]);
    }

    public function perPage(int $default = 50): int
    {
        return (int) ($this->input('per_page') ?: $default);
    }
}
