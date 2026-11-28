<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;

class TransferAdjustmentRequest extends Controller
{

    public function __construct()
    {
        //$this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }

    public function __invoke(int $id)
    {
        $transferUpdate = Transfer::find($id);
        if ( $transferUpdate->quantity == $transferUpdate->send_quantity ){
            return redirect()->back()
                ->with('error', 'Transfer adjustment send quantity need to edit');
        }

        if ($transferUpdate->adjustment_status == 'pending') {
            $transferUpdate->adjustment_status = 'processing';
            $transferUpdate->adjustment_request_by = auth()->id();
        } else {
            $transferUpdate->adjustment_status = 'pending';
            $transferUpdate->adjustment_request_by = auth()->id();
        }

        $transferUpdate->save();

        $url = url()->previous();
        $separator = str_contains($url, '?') ? '&' : '?';
        return redirect()->to($url . $separator . 'updated_id=' . $id)
            ->with('success', 'Transfer adjustment status updated Successfully');
    }
}
