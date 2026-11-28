<?php

namespace App\Constants;

class TransferStatus
{
    public const PENDING   = 'pending';
    public const COMPLETE = 'complete';
    public const CANCELLED    = 'cancelled';

    public static function values(): array
    {
        return [
            self::PENDING,
            self::COMPLETE,
            self::CANCELLED,
        ];
    }
}
