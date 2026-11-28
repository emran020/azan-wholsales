<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Popup\Popup;
use Illuminate\Http\Request;

class PopUpShowController extends Controller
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
        $popup = Popup::findOrFail($request->id);
        return response()->json([
            'success' => true,
            'data' => $popup
        ]);
    }
}
