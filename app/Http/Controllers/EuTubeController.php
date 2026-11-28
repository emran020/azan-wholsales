<?php

namespace App\Http\Controllers;

use App\Models\EurTube;
use Illuminate\Http\Request;

class EuTubeController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:eutube-list|eutube-create|eutube-edit|eutube-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:eutube-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:eutube-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:eutube-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $eutubes = EurTube::orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.eutube.index', compact('eutubes'));
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        $this->validate($request, [
            'embeded_code' => 'required',
        ]);

        $eutube = [
            'embeded_code' => $request->embeded_code,
        ];
        // return $blog;
        EurTube::create($eutube);
        return redirect()->route('admin.eutube.index')->with('success', 'EuTube Created successfully!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $eutube = EurTube::findOrFail($id);
            $view = view('admin.pages.frontend.eutube.updateform', compact('eutube'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'embeded_code' => 'required',
        ]);

        $eutube = [
            'embeded_code' => $request->embeded_code,
            'status' => $request->status,
        ];

        // return $warehouseData;

        EurTube::where('id', $id)->update($eutube);

        return redirect()->route('admin.eutube.index')->with('info', 'EuTube Updated Successfully!');
    }

    public function destroy($id)
    {
        EurTube::destroy($id);
        return redirect()->back()->with('error', 'EuTube Deleted successfully!');
    }
    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        EurTube::findOrFail($request->eutube_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'Eutube Status change successfully');
    }
}
