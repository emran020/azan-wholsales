<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Popup\Popup;

class PopUpIndexController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pop-up-list|pop-up-create|pop-up-edit|pop-up-delete');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $popups = Popup::orderBy('id', 'desc')->get();
        return view('admin.pages.frontend.popup.index', compact('popups'));
    }
}
