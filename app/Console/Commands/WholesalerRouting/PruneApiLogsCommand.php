<?php

declare(strict_types=1);

namespace App\Console\Commands\WholesalerRouting;

use App\Models\WholesalerRouting\ApiLog;
use Illuminate\Console\Command;

class PruneApiLogsCommand extends Command
{
    protected $signature = 'routing:prune-api-logs {--days= : Retention days (defaults to config)}';

    protected $description = 'Prune aged api_logs records from the logs database';

    public function handle(): int
    {
        $days = max(1, (int) ($this->option('days') ?: config('wholesaler-routing.api_logs.retention_days', 30)));
        $deleted = ApiLog::query()->where('created_at', '<', now()->subDays($days))->delete();
        $this->info("Pruned {$deleted} api_logs rows older than {$days} days.");

        return self::SUCCESS;
    }
}
