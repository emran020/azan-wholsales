<?php

namespace App\Http\Controllers\Transfer;

use App\Exports\OnlineTransferExport;
use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class OnlineTransferExportController extends Controller
{

    public function __construct()
    {
        // $this->middleware('permission:online-transfer-list', ['only' => ['__invoke']]);
    }

    public function __invoke(Request $request)
    {
        return Excel::download(new OnlineTransferExport($request), 'online-transfer-list.xlsx');
    }
}
