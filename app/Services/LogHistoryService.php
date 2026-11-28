<?php

namespace App\Services;

use App\Models\Common\StockHistory;

class LogHistoryService
{
    public static function buildHistoryLog(array $data): void
    {
        StockHistory::create($data);
    }
}
