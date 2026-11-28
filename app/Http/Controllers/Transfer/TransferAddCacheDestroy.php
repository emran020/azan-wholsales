<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferCacheService;
use Illuminate\Support\Facades\Redis;

class TransferAddCacheDestroy extends Controller
{
    public TransferCacheService $transferCacheService;
    public function __invoke(TransferCacheService $transferService)
    {
        $this->transferCacheService = $transferService;
        $this->transferCacheService->allCacheRemove();
        return back()->with('info', 'Session Clear Successfully!');
    }
}
