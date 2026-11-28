<?php

namespace App\Http\Controllers\FrontEnd\PopUp;

use App\Http\Controllers\Controller;
use App\Models\Popup\Popup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PopUpUpdateController extends Controller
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
        $request->validate([
            'title' => 'required',
            'web_id' => 'required',
            'url' => 'required',
            'popup_image' => 'nullable|image',
            'start_date_time' => 'required',
            'end_date_time' => 'required',
            'status' => 'required',
        ]);

        $popup = Popup::findOrFail($request->id);

        $file = $request->file('popup_image');
        // getRawOriginal, not the accessor: a migrated popup reads back as a
        // signed S3 URL, and only the legacy column value maps to a local file.
        $legacyImage = (string) $popup->getRawOriginal('image');

        if ($file && $legacyImage !== '') {
            $path = str_replace('/storage', 'public', $legacyImage);
            if (Storage::exists($path)) {
                Storage::delete($path);
            }
        }

        // Replacement lives on S3, so stop carrying the legacy path.
        $fileName = $file ? '' : $legacyImage;

        $popup->update([
            'title' => $request->title,
            'web_id' => $request->web_id,
            'url' => $request->url,
            'image' => $fileName,
            'page_url' => $request->page_url,
            'start_date_time' => str_replace('T', ' ', $request->start_date_time),
            'end_date_time' => str_replace('T', ' ', $request->end_date_time),
            'status' => $request->status,
            'updated_by' => Auth::id(),
        ]);

        // popup_image (form) vs image (upload field) — names differ, so
        // HasS3Upload can't pick this up automatically.
        if ($file) {
            $popup->replaceFiles('image', $file);
        }

        return redirect()->route('admin.pop-up.index')->with('success', 'Pop Up Updated Successfully');
    }
}
