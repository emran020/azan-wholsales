<?php

declare(strict_types=1);

namespace App\Services\WholesalerRouting\Adapters;

use App\Contracts\WholesalerRouting\WholesalerAdapterInterface;
use App\Models\WholesalerRouting\Wholesaler;
use InvalidArgumentException;

class WholesalerAdapterManager
{
    public function resolve(Wholesaler $wholesaler): WholesalerAdapterInterface
    {
        $driver = (string) ($wholesaler->adapter_driver ?: 'generic_rest');
        $map = (array) config('wholesaler-routing.adapters', []);

        if (! isset($map[$driver])) {
            throw new InvalidArgumentException("Unsupported wholesaler adapter driver [{$driver}].");
        }

        return app($map[$driver]);
    }
}
