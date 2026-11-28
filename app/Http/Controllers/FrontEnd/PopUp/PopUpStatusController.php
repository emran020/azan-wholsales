<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Popup\Popup;

class PopUpStatusController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pop-up-edit');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $popup = Popup::findOrFail($request->id);
        $popup->status = $request->status;
        $popup->save();
        return redirect()->back()->with('success', 'Pop Up status updated successfully');
    }
}
