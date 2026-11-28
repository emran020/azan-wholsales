<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferService;

class TransferComplete extends Controller
{
    public function __invoke($id, TransferService $transferService)
    {
        try {
            $transferService->completeTransfer($id);

            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Completed successfully!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
