<?php

declare(strict_types=1);

namespace App\Services\Ai;

use App\Repositories\Contracts\AiBudgetRepositoryInterface;
use App\Repositories\Contracts\AiRequestRepositoryInterface;
use Illuminate\Support\Carbon;

/**
 * Checked before a call is made, not after the bill arrives.
 *
 * Spend is measured from ai_requests, so a budget covers every feature that
 * goes through AiClient without each one having to track its own total.
 */
class BudgetGuard
{
    public function __construct(
        private readonly AiBudgetRepositoryInterface $budgets,
        private readonly AiRequestRepositoryInterface $requests,
    ) {}

    /** @return string|null  null when the call may proceed, else why it may not */
    public function blockReason(string $feature, ?int $userId): ?string
    {
        foreach ($this->budgets->applicableTo($feature, $userId) as $budget) {
            $since = $budget->period === 'day'
                ? Carbon::now()->startOfDay()
                : Carbon::now()->startOfMonth();

            $spent = match ($budget->scope) {
                'feature' => $this->requests->spend($since, $budget->scope_key),
                'user' => $this->requests->spend($since, null, (int) $budget->scope_key),
                default => $this->requests->spend($since),
            };

            if ($spent >= (float) $budget->limit_usd) {
                return sprintf(
                    '%s budget reached: $%s spent of $%s this %s.',
                    ucfirst($budget->scope),
                    number_format($spent, 2),
                    number_format((float) $budget->limit_usd, 2),
                    $budget->period,
                );
            }
        }

        return null;
    }
}
