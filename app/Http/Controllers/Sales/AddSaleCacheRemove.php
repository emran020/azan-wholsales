<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redis;

class AddSaleCacheRemove extends Controller
{
    public function __invoke($id)
    {
        $key = $this->newOrdersKey($id);
        $header = $this->headerInfoKey();
        $totalCalculation = $this->totalCalculation($id);
        Redis::del($key);
        Redis::del($header);
        Redis::del($totalCalculation);

        return back()->with('info', 'Session Clear Successfully!');
    }

    public function newOrdersKey($customerId): string
    {

        $userId = auth()->id();
        return "invoice:{$userId}_" . $customerId.'_SAVERS';
    }

    public function headerInfoKey(): string
    {
        $userId = auth()->id();
        return "invoice:{$userId}" .'_header';
    }

    public function totalCalculation($customerId): string
    {
        $userId = auth()->id();
        return  "invoice:{$userId}:{$customerId}:totals";
    }
}
