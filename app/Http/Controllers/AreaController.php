<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\District;
use App\Models\Division;
use Illuminate\Http\Request;

class AreaController extends Controller
{

    function __construct()
    {
        $this->middleware('permission:areas-list|areas-create|areas-edit|areas-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:areas-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:areas-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:areas-delete', ['only' => ['destroy']]);
    }
    public function index(Request $request)
    {
        $per_page = $request->input('per_page', 50);
        $division_id = $request->input('division_id');
        $district_id = $request->input('district_id');
        $search = $request->input('search', $request->input('keyword'));

        $query = Area::with(['district.division']);

        if ($division_id) {
            $query->whereHas('district', function ($q) use ($division_id) {
                $q->where('division_id', $division_id);
            });
        }

        if ($district_id) {
            $query->where('district_id', $district_id);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', '%' . $search . '%')
                  ->orWhere('bn_name', 'LIKE', '%' . $search . '%');
            });
        }

        $areas = $query->orderBy('id', 'DESC')
            ->paginate($per_page)
            ->withQueryString();

        $divisions = Division::orderBy('division_name', 'ASC')->get(['id', 'division_name']);
        $districts = District::with('division:id,division_name')->orderBy('district_name', 'ASC')->get(['id', 'division_id', 'district_name']);

        return view('admin.pages.settings.location.area.index', compact('areas', 'districts', 'divisions', 'per_page', 'division_id', 'district_id', 'search'));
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
        $this->validate($request, [
            'district_id' => 'required',
            'name' => 'required',
        ]);

        $areas = Area::Create([
            'district_id' => $request->district_id,
            'name' => $request->name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ]);

        return redirect()->route('admin.areas.index')->with('success', 'Area Created successfully!');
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
            $area = Area::findOrFail($id);
            $district = District::orderBy('id', 'ASC')->get();
            $view = view('admin.pages.settings.location.area.updateform', compact('area', 'district'))->render();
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
        $this->validate($request, [
            'district_id' => 'required',
            'name' => 'required',
        ]);

        $areaData = [
            'district_id' => $request->district_id,
            'name' => $request->name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ];
        Area::where('id', $id)->update($areaData);

        return redirect()->route('admin.areas.index')->with('info', 'Area Updated successfully!');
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
}
