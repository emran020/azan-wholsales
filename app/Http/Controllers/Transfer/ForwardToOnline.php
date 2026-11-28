<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;

class ForwardToOnline extends Controller
{

    public function __construct()
    {
        //$this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }

    public function __invoke(int $id)
    {
        $transferUpdate = Transfer::find($id);

       if ($transferUpdate->online_transfer == 2) {
            $transferUpdate->online_transfer = 1;
            $transferUpdate->forward_by = auth()->id();
        } else {
            $transferUpdate->online_transfer = 2;
            $transferUpdate->forward_by = auth()->id();
        }
        $transferUpdate->save();

        $url = url()->previous();
        $separator = str_contains($url, '?') ? '&' : '?';
        return redirect()->to($url . $separator . 'updated_id=' . $id)
            ->with('success', 'Transfer '. ($transferUpdate->online_transfer == 2 ? 'Forwarded' : 'Returned') .' Successfully');
    }
}
