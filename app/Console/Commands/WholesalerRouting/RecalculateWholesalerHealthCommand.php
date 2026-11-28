<?php

declare(strict_types=1);

namespace App\Console\Commands\WholesalerRouting;

use App\Services\WholesalerRouting\WholesalerHealthService;
use Illuminate\Console\Command;

class RecalculateWholesalerHealthCommand extends Command
{
    protected $signature = 'routing:recalculate-health';

    protected $description = 'Recalculate 24h reliability health scores for all wholesalers';

    public function handle(WholesalerHealthService $health): int
    {
        $health->recalculateAll();
        $this->info('Recalculated wholesaler health scores.');

        return self::SUCCESS;
    }
}
