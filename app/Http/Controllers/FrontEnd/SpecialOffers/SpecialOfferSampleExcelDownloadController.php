<?php

namespace App\Http\Controllers\FrontEnd\SpecialOffers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SpecialOfferSampleExcelDownloadController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:special-offers-create');
    }

    /**
     * Handle the incoming request.
     */
    public function downloadSample(Request $request)
    {
        $filePath = public_path('csv/special-offers-sample.xlsx');
        if (file_exists($filePath)) {
            return response()->download($filePath);
        }
        return redirect()->back()->with('error', 'Sample file not found.');
    }
}
