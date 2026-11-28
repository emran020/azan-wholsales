<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use App\Models\ProductOrder;
use App\Services\RecordLockService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;

class UpdateSaleCacheRemove extends Controller
{
    public function __invoke($id, RecordLockService $lockService)
    {
        $order = ProductOrder::find($id);
        if ($order) {
            $lockService->release($order, auth()->id());
        }

        $userId = Auth::id();
        $key = $this->ordersKey($userId, $id ?? null);
        $orderKey = $key . ':order';

        Redis::expire($key, 0);
        Redis::expire($orderKey, 0);

        return back()->with('info', 'Session Clear Successfully!');
    }

    protected function ordersKey(int $userId, $orderId = null): string
    {
        return "invoice:{$userId}" . ($orderId ? ":{$orderId}" : "");
    }
}
