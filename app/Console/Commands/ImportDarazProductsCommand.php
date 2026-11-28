<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Jobs\Daraz\ImportDarazProductsJob;
use EurasiaCore\Models\Daraz\DarazAccount;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportDarazProductsCommand extends Command
{
    protected $signature = 'daraz:import-products {--account= : Daraz account ID} {--limit=500 : Max products to queue}';
    protected $description = 'Queue eligible products (product_type=1 and status_2=1) for import to Daraz Seller Panel';

    public function handle(): int
    {
        $accountQuery = DarazAccount::where('is_active', true);
        if ($this->option('account')) {
            $accountQuery->where('id', (int) $this->option('account'));
        }
        $account = $accountQuery->first();

        if (!$account) {
            $this->error('No active Daraz account found.');
            return self::FAILURE;
        }

        $limit = max(1, (int) $this->option('limit'));
        $alreadySynced = DB::table('daraz_product_mappings')
            ->where('daraz_account_id', $account->id)
            ->where('sync_status', 'synced')
            ->pluck('product_id');

        $productIds = DB::table('products')
            ->where('product_type', 1)
            ->where('status_2', 1)
            ->whereNull('deleted_at')
            ->whereNotIn('id', $alreadySynced)
            ->orderBy('id')
            ->limit($limit)
            ->pluck('id')
            ->all();

        if (empty($productIds)) {
            $this->info('All eligible products (product_type=1, status_2=1) are already synced.');
            return self::SUCCESS;
        }

        foreach (array_chunk($productIds, 25) as $chunk) {
            ImportDarazProductsJob::dispatch($account->id, $chunk);
        }

        $this->info('Queued ' . count($productIds) . " product(s) for import to Daraz account #{$account->id}.");
        return self::SUCCESS;
    }
}
