<?php

namespace App\Constants;

class ActionType
{
    public const STORE   = 'store';
    public const UPDATE = 'update';
    public const RETURN    = 'return';
    public const CANCEL    = 'cancel';
    public const ADJUSTMENT   = 'adjustment';

    public const DELETE  = 'delete';
    public const DEPARTURE    = 'departure';
    public const RECEIVED    = 'received';
    public const ADDITION    = 'addition';
    public const SUBTRACTION    = 'subtraction';

    public static function values(): array
    {
        return [
            self::STORE,
            self::UPDATE,
            self::CANCEL,
            self::RETURN,
            self::ADJUSTMENT,
            self::DELETE,
            self::DEPARTURE,
            self::RECEIVED,
            self::ADDITION,
            self::SUBTRACTION,
        ];
    }
}
