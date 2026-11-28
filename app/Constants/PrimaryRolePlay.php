<?php

namespace App\Constants;

use App\Constants\RouteNames;

class PrimaryRolePlay
{
    public const SUPER_ADMIN = 'superadmin';
    public const PRODUCT     = 'product';
    public const PURCHASE    = 'purchase';
    public const SALE        = 'sale';
    public const DEFAULT     = 'default';

    public static function values(): array
    {
        return [
            self::SUPER_ADMIN,
            self::PRODUCT,
            self::PURCHASE,
            self::SALE,
            self::DEFAULT,
        ];
    }

    /** Get dashboard route name by primary role */
    public static function dashboardRoute(?string $role): string
    {
        if (! $role || ! in_array($role, self::values(), true)) {
            return RouteNames::DEFAULT; // safe default
        }

        return match ($role) {
            self::SUPER_ADMIN => RouteNames::DASHBOARD,
            self::PRODUCT     => RouteNames::PRODUCT,
            self::PURCHASE    => RouteNames::PURCHASE,
            self::SALE        => RouteNames::SALE,
            self::DEFAULT     => RouteNames::DEFAULT,
        };
    }
}
