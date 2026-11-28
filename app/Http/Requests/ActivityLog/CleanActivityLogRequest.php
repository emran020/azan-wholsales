<?php

declare(strict_types=1);

namespace App\Http\Requests\ActivityLog;

use Illuminate\Foundation\Http\FormRequest;

class CleanActivityLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->hasRole('SuperAdmin');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'retention'          => ['required', 'string', 'in:1,7,30,60,90,180,365,all'],
            'log_name'           => ['nullable', 'string', 'max:100'],
            'confirm_delete_all' => ['accepted_if:retention,all'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'confirm_delete_all.accepted_if' => 'Please confirm before deleting all activity log records.',
        ];
    }

    public function olderThanDays(): ?int
    {
        $retention = (string) $this->validated('retention');

        return $retention === 'all' ? null : (int) $retention;
    }

    public function targetLogName(): ?string
    {
        $logName = trim((string) ($this->validated('log_name') ?? ''));

        return $logName !== '' ? $logName : null;
    }
}
