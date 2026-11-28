<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;

class TransferReceived extends Controller
{
    public function __invoke(Request $request)
    {
        $transfer = Transfer::findOrFail($request->id);
        $transfer->action = "received";
        $transfer->received_by = auth()->id();
        $transfer->save();

        $url = url()->previous();
        $separator = str_contains($url, '?') ? '&' : '?';
        return redirect()->to($url . $separator . 'updated_id=' . $request->id)
            ->with('success', 'Transfer '. 'Received' .' Successfully');
    }
}
