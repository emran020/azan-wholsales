<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SiteSetting;
use App\Models\SiteSettingDetails;

class SiteSettingDetailsController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:sitesettings-list|sitesettings-create|sitesettings-edit|sitesettings-delete', ['only' => ['index','show']]);
         $this->middleware('permission:sitesettings-create', ['only' => ['create','store']]);
         $this->middleware('permission:sitesettings-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:sitesettings-delete', ['only' => ['destroy']]);
         $this->middleware('permission:site-update', ['only' => ['siteupdate']]);
    }
    public function index()
    {
         $siteSettings = SiteSetting::orderBy('title','ASC')->get(); 
         return view('admin.pages.settings.siteSetting.index',compact('siteSettings'));
    }

    public function siteSettingsDetails($id)
    {
         $siteSetting = SiteSetting::findOrFail($id); 
         $siteSettingsDetials = SiteSettingDetails::with('files')->where('site_setting_id',$id)->get(); 
         return view('admin.pages.settings.siteSetting.siteSettingDetails',compact('siteSettingsDetials','siteSetting'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $siteSettings = SiteSettingDetails::findOrFail($id);
            $view = view('admin.pages.settings.siteSetting.updateform', compact('siteSettings'))->render();
            return response()->json(['html' => $view]);
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
		$ss = SiteSettingDetails::findOrFail($id);

		$siteData = [
            'title' => $request->title,
            'url' => $request->url,
            'short_info' => $request->short_info,
        ];

         //return $siteData;
        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up uploaded image/icon.
        $ss->update($siteData);

        return redirect()->back()->with('info', 'Update Successfully');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function site(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $siteSettings = SiteSetting::findOrFail($id);
            $view = view('admin.pages.settings.siteSetting.updatesite', compact('siteSettings'))->render();
            return response()->json(['html' => $view]);
        }
    }
     
    public function siteupdate(Request $request, $id)
    {
        $ss = SiteSetting::findOrFail($id);
		$Data = [
            'title' => $request->title,
            'web_id' => $request->web_id,
        ];
         //return $siteData;
         SiteSetting::where('id', $id)->update($Data);

        return redirect()->back()->with('info', 'Update Successfully');
    }
}
