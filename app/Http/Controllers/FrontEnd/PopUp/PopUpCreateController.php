<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PopUpCreateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pop-up-create');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('admin.pages.frontend.popup.create');
    }
}
