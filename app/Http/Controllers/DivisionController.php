<?php

namespace App\Http\Controllers;

use App\Models\Division;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;

class DivisionController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:divisions-list|divisions-create|divisions-edit|divisions-delete', ['only' => ['index','show']]);
         $this->middleware('permission:divisions-create', ['only' => ['create','store']]);
         $this->middleware('permission:divisions-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:divisions-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $divisions = Division::orderBy('id', 'ASC')->get();
        return view('admin.pages.settings.location.division.index', compact('divisions'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request,[
            'division_name' => 'required',
        ]);

        $divisions = Division::Create([
            'division_name' => $request->division_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ]) ;

        return redirect()->route('admin.divisions.index')->with('success','Division Created successfully!');


    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $division = Division::findOrFail($id);
            $view = view('admin.pages.settings.location.division.updateform', compact('division'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this-> validate($request,[
            'division_name' => 'required',
        ]);

        $divisionData = [
            'division_name' => $request->division_name,
            'bn_name' => $request->bn_name,
            'url' => $request->url,
        ] ;
        Division::where('id', $id)->update($divisionData);

        return redirect()->route('admin.divisions.index')->with('info','Division Updated successfully!');
    }

    public function destroy($id)
    {
        // Division::destroy($id);
        // return redirect()->back()->with('error','Division Deleted successfully!');
    }
}
