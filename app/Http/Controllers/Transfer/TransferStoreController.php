<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferCacheService;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;

class TransferStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:transfer-create', ['only' => ['__invoke']]);
    }

    public TransferCacheService $transferCacheService;
    public function __invoke(Request $request, TransferService $transferService, TransferCacheService $transferCacheService)
    {
        try {
            $transferService->createTransfer($request);
            $this->transferCacheService = $transferCacheService;
            $this->transferCacheService->allCacheRemove();
            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Added Successfully');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
