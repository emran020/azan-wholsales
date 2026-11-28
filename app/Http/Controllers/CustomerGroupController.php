<?php

namespace App\Http\Controllers;

use App\Models\CustomerGroup;
use Illuminate\Http\Request;

class CustomerGroupController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:customer_groups-list|customer_groups-create|customer_groups-edit|customer_groups-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:customer_groups-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:customer_groups-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:customer_groups-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $customer_groups = CustomerGroup::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.customer_group.index', compact('customer_groups'));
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
            'name' => 'required',
            'percent' => 'required',
        ]);

        $customer_group = [
            'name' => $request->name,
            'percent' => $request->percent,
            'discount' => $request->discount,
        ];

        CustomerGroup::create($customer_group);
        return redirect()->route('admin.customer_groups.index')->with('success', 'Group Customer Created Successfully!');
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

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $customer_group = CustomerGroup::findOrFail($id);
            $view = view('admin.pages.settings.customer_group.updateform', compact('customer_group'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $customer_group = [
            'name' => $request->name,
            'percent' => $request->percent,
            'discount' => $request->discount,
        ];

        CustomerGroup::where('id', $id)->update($customer_group);
        return redirect()->route('admin.customer_groups.index')->with('info', 'Group Customer Updated Successfully!');
    }

    public function destroy($id)
    {
        CustomerGroup::destroy($id);
        return redirect()->back()->with('error', 'Group Customer Deleted successfully!');
    }
}
