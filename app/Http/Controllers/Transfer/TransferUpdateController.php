<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;


class TransferUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }
    public function __invoke($id, Request $request, TransferService $transferService)
    {
        try {
            $transferService->updateTransfer($id, $request);

            return redirect()
                ->route('admin.transfer.index')
                ->with('success', 'Transfer Added Successfully!!!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
