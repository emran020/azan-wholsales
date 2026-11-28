<?php

namespace App\Services\Transfer;

use Illuminate\Support\Facades\Redis;
use PhpOffice\PhpSpreadsheet\Calculation\Logical\Boolean;

class TransferCacheService
{
    public function headerInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header_transfer';
    }

    public function newTransferKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" . 'TRANSFER_SAVERS';
    }

    public function transferUpdateKey($id): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}_" .$id. 'TRANSFER_UPDATE_SAVERS';
    }

    public function allCacheRemove(): void
    {
        $headerKey = $this->headerInfoKey();
        $transferKey = $this->newTransferKey();
        Redis::del($headerKey);
        Redis::del($transferKey);
    }

    public function allUpdateCacheRemove($id): void
    {
        $transferKey = $this->transferUpdateKey($id);
        Redis::del($transferKey);
    }

    public function ascendingOrder(array $items): array
    {
        usort($items, function ($a, $b) {
            return $a['transfer_key'] <=> $b['transfer_key'];
        });

        return $items;
    }
}
