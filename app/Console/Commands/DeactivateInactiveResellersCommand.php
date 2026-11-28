<?php

namespace App\Console\Commands;

use App\Services\Reseller\ResellerInactivityService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class DeactivateInactiveResellersCommand extends Command
{
    protected $signature = 'resellers:deactivate-inactive
                            {--days=30 : Number of days without any valid order before deactivation}
                            {--grace=30 : Grace period in days after joining or reactivation}
                            {--dry-run : Preview affected resellers and stores without updating database}';

    protected $description = 'Automatically deactivate resellers and reseller stores with no valid order in the last N days';

    public function handle(ResellerInactivityService $service): int
    {
        $days = max(1, (int) $this->option('days'));
        $grace = max(0, (int) $this->option('grace'));
        $dryRun = (bool) $this->option('dry-run');

        $result = $service->deactivateInactive($days, $grace, $dryRun);

        $modeLabel = $dryRun ? '[DRY-RUN] Would deactivate' : 'Deactivated';
        $this->info(sprintf(
            '%s %d reseller(s) and %d reseller store(s) (Order cutoff: %s, Grace cutoff: %s).',
            $modeLabel,
            $result['resellers_count'],
            $result['stores_count'],
            $result['cutoff_date'],
            $result['grace_cutoff']
        ));

        if (! $dryRun && ($result['resellers_count'] > 0 || $result['stores_count'] > 0)) {
            Log::info('Auto-deactivated inactive resellers and stores', $result);
        }

        return self::SUCCESS;
    }
}
