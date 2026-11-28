<?php

namespace App\Http\Controllers;

use App\Models\SocialEvent;
use Illuminate\Http\Request;

class SocialEventController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:social_events-list|social_events-create|social_events-edit|social_events-delete', ['only' => ['index','show']]);
         $this->middleware('permission:social_events-create', ['only' => ['create','store']]);
         $this->middleware('permission:social_events-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:social_events-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $socialEvents = SocialEvent::with('files')->orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.social_event.index', compact('socialEvents'));
    }


    public function create()
    {
        //return
    }


    public function store(Request $request)
    {

        $socialEvent = [
            'name' => $request->name,
            'url' => $request->url,
            'web_id' => $request->web_id,
            'status' => 0,
        ];
        // return $socialEvent;
        SocialEvent::create($socialEvent);
        return redirect()->route('admin.social_events.index')->with('success', 'Social Event Created successfully!');
    }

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

        $socialEvent = [
            'name' => $request->name,
            'url' => $request->url,
            'web_id' => $request->web_id,
            'status' => 1,
        ];
        // return $socialEvent;

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded image.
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
