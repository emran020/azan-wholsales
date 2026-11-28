<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferCacheService;
use Illuminate\Support\Facades\Redis;

class TransferUpdateCacheDestroy extends Controller
{
    public TransferCacheService $transferCacheService;
    public function __invoke($id, TransferCacheService $transferService)
    {
        $this->transferCacheService = $transferService;
        $this->transferCacheService->allUpdateCacheRemove($id);
        return back()->with('info', 'Session Clear Successfully!');
    }
}
