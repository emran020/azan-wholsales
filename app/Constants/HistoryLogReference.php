<?php

namespace App\Constants;

class HistoryLogReference
{
    public const PURCHASE   = 'purchase';
    public const SALE = 'sale';
    public const TRANSFER    = 'transfer';
    public const ADJUSTMENT  = 'adjustment';

    public static function values(): array
    {
        return [
            self::PURCHASE,
            self::SALE,
            self::TRANSFER,
            self::ADJUSTMENT,
        ];
    }
}
