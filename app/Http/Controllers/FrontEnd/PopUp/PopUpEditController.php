<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Popup\Popup;

class PopUpEditController extends Controller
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
        return view('admin.pages.frontend.popup.edit', compact('popup'));
    }
}
