<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Popup\Popup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PopUpStoreController extends Controller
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
        $request->validate([
            'title' => 'required',
            'web_id' => 'required',
            'url' => 'required',
            'popup_image' => 'required|image',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'status' => 'required',
        ]);

        $popUp = new Popup();
        $popUp->title = $request->title;
        $popUp->web_id = $request->web_id;
        $popUp->url = $request->url;
        $popUp->page_url = $request->page_url;
        // Legacy column stays empty — the image lives in the file manager now
        // and `image` only survives as a fallback for un-migrated popups.
        $popUp->image = '';
        $popUp->start_date_time = str_replace('T', ' ', $request->start_date_time);
        $popUp->end_date_time = str_replace('T', ' ', $request->end_date_time);
        $popUp->status = $request->status;
        $popUp->created_by = Auth::id();
        $popUp->save();

        // The form input is named popup_image while the upload field is
        // `image`, so HasS3Upload's automatic request handling can't match it
        // and the file is attached explicitly, after the row has an id.
        if ($file = $request->file('popup_image')) {
            $popUp->replaceFiles('image', $file);
        }

        return redirect()->route('admin.pop-up.index')->with('success', 'Pop Up created successfully');
    }
}
