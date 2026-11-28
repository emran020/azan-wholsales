<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransferAdjustmentVerify extends Controller
{

    public function __construct()
    {
        //$this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        $transfer = Transfer::findOrFail($request->id);
        $transfer->review_status = $request->action_type;
        $transfer->save();

        $url = url()->previous();
        $separator = str_contains($url, '?') ? '&' : '?';
        return redirect()->to($url . $separator . 'updated_id=' . $request->id)
            ->with('success', 'Transfer '. ucfirst($request->action_type) .' Successfully');
    }
}
