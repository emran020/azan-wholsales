<?php

namespace App\Constants;

class RouteNames
{
    public const DASHBOARD   = 'admin.dashboard';
    public const PRODUCT = 'admin.products.index';
    public const PURCHASE = 'admin.purchase.index';
    public const SALE = 'admin.sales.index';
    public const CUSTOMER = 'admin.customer.index';
    public const SUPPLIER = 'admin.supplier.index';
    public const TRANSFER = 'admin.transfer.index';
    public const QUOTATION = 'admin.quotation.index';
    public const DEFAULT = 'admin.dashboard';

    public static function values(): array
    {
        return [
            self::DASHBOARD,
            self::PRODUCT,
            self::PURCHASE,
            self::SALE,
            self::CUSTOMER,
            self::SUPPLIER,
            self::TRANSFER,
            self::QUOTATION,
            self::DEFAULT,
        ];
    }
}
