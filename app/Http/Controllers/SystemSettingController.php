<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:system_settings-list|system_settings-create|system_settings-edit|system_settings-delete', ['only' => ['index','show']]);
         $this->middleware('permission:system_settings-create', ['only' => ['create','store']]);
         $this->middleware('permission:system_settings-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:system_settings-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $system_settings = SystemSetting::all();
        return view('admin.pages.settings.system_settings.index', compact('system_settings'));
    }

    public function update(Request $request,$id)
    {
        // return $request->all();

        $system_settings = [

            'site_name' => $request->site_name,
            'email' => $request->email,
            'shipping_inside' => $request->shipping_inside,
            'shipping_outside' => $request->shipping_outside,
            'free_shipping_inside' => $request->free_shipping_inside,
            'free_shipping_outside' => $request->free_shipping_outside,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'each_point_for' => $request->for_each_point

        ];

        // Only the Saverspharma tab renders this field, so the other tabs
        // must not blank it.
        if ($request->has('search_placeholder')) {
            $request->validate(['search_placeholder' => 'nullable|string|max:255']);
            $system_settings['search_placeholder'] = $request->search_placeholder;
        }

        SystemSetting::where('web_id', $id)->update($system_settings);

        return redirect()->route('admin.system_settings')->with('info','System Settings Updated successfully!');

    }


}
