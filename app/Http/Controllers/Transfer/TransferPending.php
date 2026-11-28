<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferService;

class TransferPending extends Controller
{
    public function __invoke($id, TransferService $transferService)
    {
        try {
            $transferService->pendingTransfer($id);

            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Pending successfully!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
