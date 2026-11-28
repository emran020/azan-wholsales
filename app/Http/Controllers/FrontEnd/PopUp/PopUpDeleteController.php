<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Popup\Popup;
use Illuminate\Support\Facades\Storage;

class PopUpDeleteController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:pop-up-delete');
    }

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $popup = Popup::findOrFail($request->id);
        if ($popup->image) {
            $path = str_replace('/storage', 'public', $popup->image);
            if (Storage::exists($path)) {
                Storage::delete($path);
            }
        }
        $popup->delete();
        $popup->update(['status' => 0]);
        return redirect()->route('admin.pop-up.index')->with('error', 'Pop Up Deleted Successfully');
    }
}
