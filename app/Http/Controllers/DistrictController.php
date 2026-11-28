<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;

class DistrictController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:districts-list|districts-create|districts-edit|districts-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:districts-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:districts-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:districts-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = \Request::get('per_page') ?: 100;
        $keyword = $request->keyword;

        $districts = District::orderBy('division_id', 'ASC')
            ->withFilters($request->keyword)
            ->paginate($per_page)
            ->withPath('districts?keyword=' . $request->keyword);

        $divisions = Division::orderBy('id', 'ASC')->get();

        return view('admin.pages.settings.location.district.index', compact('districts', 'divisions', 'per_page', 'keyword'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'division_id' => 'required',
            'district_name' => 'required|unique:districts,district_name',
        ]);

        $district = District::Create([
            'division_id' => $request->division_id,
            'district_name' => $request->district_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ]);

        return redirect()->route('admin.districts.index')->with('success', 'District Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $district = District::findOrFail($id);
            $divisions = Division::orderBy('id', 'ASC')->get();
            $view = view('admin.pages.settings.location.district.updateform', compact('district', 'divisions'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'division_id' => 'required',
            'district_name' => 'required|unique:districts,district_name,' . $id,
        ]);

        $districtData = [
            'division_id' => $request->division_id,
            'district_name' => $request->district_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ];
        District::where('id', $id)->update($districtData);

        return redirect()->route('admin.districts.index')->with('info', 'District Updated successfully!');
    }

    public function destroy($id)
    {
        $brand = District::findOrFail($id);
        District::destroy($id);
        return redirect()->back()->with('error', 'District Deleted successfully!');
    }
}
