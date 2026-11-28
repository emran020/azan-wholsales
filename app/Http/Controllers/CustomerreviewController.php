<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerreviewController extends Controller
{
    //
	function __construct()
    {
         
    }
	 public function index()
    {
        $socialEvents = SocialEvent::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.social_event.index', compact('socialEvents'));
    }


    public function create(Request $request)
    {
        
		
    }
	
	public function store(Request $request)
    {
		
		$request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        ]);

		if( $file = $request->file('image') ) {
			// The form input is named `image`, matching SocialEvent::$uploadFields,
			// so HasS3Upload uploads and resizes it on create. The legacy column
			// stays empty and only survives as a fallback for un-migrated rows.
			$socialEvent = [
				'name' => $request->name,
				'customer_id' => $request->id,
				'image' => '',
				'url' => '',
				'web_id' => 1,
				'status' => 0,
			];
			SocialEvent::create($socialEvent);
			return response()->json(['message' => 'Image uploaded successfully']);
        }else{
			return response()->json(['message' => 'No image uploaded'], 400);
		}
    
    }

    // public function store(Request $request)
    // {
		
		// $request->validate([
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        // ]);

		// if($request->hasFile('image')) {
            // $path = 'social_event/s';
			// $file = $request->file('image');
            // $fileName = $this->file($file,$path,290,290);
			// $socialEvent = [
				// 'name' => $request->name,
				// 'customer_id' => $request->id,
				// 'image' => $fileName,
				// 'url' => '',
				// 'web_id' => 1,
				// 'status' => 0,
			// ];
			// return response()->json(['message' => 'Image uploaded successfully']);
        // }else{
			// return response()->json(['message' => 'No image uploaded'], 400);
		// }
        
       
    // }
	
	// public function imageupload(Request $request)
    // {
        // $request->validate([
            // 'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'
        // ]);

        // if ($request->hasFile('image')) {
            // $image = $request->file('image');
            // $imageName = time() . '.' . $image->getClientOriginalExtension();
            // $image->move(public_path('images'), $imageName);

            // return response()->json(['message' => 'Image uploaded successfully']);
        // } else {
            // return response()->json(['message' => 'No image uploaded'], 400);
//         }
//     }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $event = SocialEvent::findOrFail($id);
            $view = view('admin.pages.frontend.social_event.updateform', compact('event'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        // $this->validate($request, [
        //     'name' => 'required',
        //     'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        //     'url' => 'required',
        // ]);

		$old_img = SocialEvent::findOrFail($id);
        $file = $request->file('image');
        // getRawOriginal, not the accessor: a migrated row reads back as a
        // signed S3 URL, and only the column value maps to a local file.
        $legacyImage = (string) $old_img->getRawOriginal('image');

        if ($file && $legacyImage !== '') {
            Storage::delete('public' . $legacyImage);
        }

        $socialEvent = [
            'name' => $request->name,
            // Keep the legacy path when nothing new was uploaded — the old code
            // blanked it on every edit — and clear it once S3 holds the image.
            'image' => $file ? '' : $legacyImage,
            'url' => $request->url,
            'status' => 1,
        ];

        // Model instance, not SocialEvent::where(...)->update(): a query-builder
        // update fires no model events, so HasS3Upload would never see the file.
        $old_img->update($socialEvent);
        return redirect()->route('admin.social_events.index')->with('info', 'Social Event Updated Successfully!');
    }

    public function destroy($id)
    {
        // $event = SocialEvent::find($id);
		// if ($event->image) {
		// 	Storage::delete('public' . $event->image);
		// }
        SocialEvent::destroy($id);
        return redirect()->back()->with('error', 'Delete Successfully');
    }
    public function activeInactive(Request $request,$id)
    {
        SocialEvent::findOrFail($id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
