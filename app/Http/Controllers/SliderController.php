<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:sliders-list|sliders-create|sliders-edit|sliders-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:sliders-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:sliders-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:sliders-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $sliders = Slider::with('files')->orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.slider.index', compact('sliders'));
    }


    public function create()
    {
        //
    }


    public function store(Request $request)
    {

        $this->validate($request, [
            // 'title' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            'photo_mobile' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:10240',
            // 'photo_alt' => 'required',
            // 'url' => 'required',
            // 'phone' => 'required',
        ]);

        $slider = [
            'title' => $request->title,
            'web_id' => $request->web_id,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
            'status' => 0,
        ];
        //return $slider;
        Slider::create($slider);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider Created successfully!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $slider = Slider::findOrFail($id);
            $view = view('admin.pages.frontend.slider.updateform', compact('slider'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $this->validate($request, [
            // 'title' => 'required',
            'photo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            'photo_mobile' => 'image|mimes:jpeg,png,jpg,gif,svg|max:10240',
            // 'photo_alt' => 'required',
            // 'url' => 'required',
            // 'phone' => 'required',
        ]);

        $old_img = Slider::find($id);

        $sliderData = [
            'title' => $request->title,
            'web_id' => $request->web_id,
            'photo_alt' => $request->photo_alt,
            'photo_description' => $request->photo_description,
            'url' => $request->url,
        ];

        // return $sliderData;

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded photo.
        $old_img->update($sliderData);

        return redirect()->route('admin.sliders.index')->with('info', 'Slider Updated Successfully!');
    }


    public function destroy($id)
    {
        //
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        Slider::findOrFail($request->slider_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Slider Status change successfully');
    }

    public function reorder(Request $request)
    {
        $this->validate($request, [
            'order'   => 'required|array',
            'order.*' => 'integer|exists:sliders,id',
        ]);

        foreach ($request->order as $position => $id) {
            Slider::where('id', $id)->update(['sort_order' => $position + 1]);
        }

        return response()->json(['success' => true, 'message' => 'Slider order saved successfully.']);
    }
}