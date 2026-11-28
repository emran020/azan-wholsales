<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PromoAd;

class PromoadsController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:promo-list|promo-create|promo-edit|promo-delete', ['only' => ['index','show']]);
         $this->middleware('permission:promo-create', ['only' => ['create','store']]);
         $this->middleware('permission:promo-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:promo-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $promoads = PromoAd::with('files')->orderBy('position_in_row','ASC')->get();
        // return $promoads;
        return view('admin.pages.settings.promoads.index',compact('promoads'));
    }


    public function create()
    {
        //
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'web_id' => 'required',
            'url' => 'required',
            'box_position' => 'required|string',
            'image' => 'required|image',
            'title_image' => 'nullable|image',
        ]);

        $position = explode('-', $request->box_position);
        $promoData = [
            'name' => $request->name,
            'web_id' => $request->web_id,
            'url' => $request->url,
            'position_in_row' => $position[0],
            'position_in_column' => $position[1],
            'short_description' => $request->short_description ?? '',
            'status' => 1,
        ];

        PromoAd::create($promoData);

        return redirect()->route('admin.promo.index')->with('success','Promo Ad Created successfully!');
    }
    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {

        if ($request->ajax()) {
            $id = $request->id;
		    $promoads = PromoAd::findOrFail($id);
            $view = view('admin.pages.settings.promoads.updateform', compact('promoads'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {

        $oldData = PromoAd::find($id);

		$position = explode('-', $request->box_position);
		$brandData = [
            'name' => $request->name,
            'web_id' => $request->web_id,
            'url' => $request->url,
            'position_in_row' => $position[0],
            'position_in_column' => $position[1],
            'short_description' => $request->short_description,
        ];

        // return $brandData;
        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up uploaded images.
        $oldData->update($brandData);

        return redirect()->route('admin.promo.index')->with('info','Promo Ads Updated successfully!');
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
        PromoAd::findOrFail($request->promoad_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'PromoAd Status change successfully');
    }
}
