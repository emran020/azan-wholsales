<?php

declare(strict_types=1);

namespace App\Console\Commands;

use EurasiaCore\Models\Daraz\DarazAccount;
use EurasiaCore\Services\Daraz\DarazClient;
use Illuminate\Console\Command;

class RefreshDarazTokenCommand extends Command
{
    protected $signature = 'daraz:refresh-token';
    protected $description = 'Refresh Daraz OAuth2 access tokens expiring within 48 hours';

    public function handle(DarazClient $client): int
    {
        $accounts = DarazAccount::where('is_active', true)
            ->whereNotNull('refresh_token')
            ->where(function ($q) {
                $q->whereNull('token_expires_at')
                    ->orWhere('token_expires_at', '<=', now()->addHours(48));
            })
            ->get();

        foreach ($accounts as $account) {
            try {
                $res = $client->refreshToken($account);
                $this->info("Refreshed Daraz token for account #{$account->id}: ok=" . ($res['ok'] ? 'yes' : 'no'));
            } catch (\Throwable $e) {
                $this->error("Account #{$account->id} refresh failed: {$e->getMessage()}");
            }
        }

        return self::SUCCESS;
    }
}
