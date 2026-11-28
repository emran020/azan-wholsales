<?php

namespace App\Http\Controllers;

use App\Models\ChartItem;
use Illuminate\Http\Request;

class ChartOfAccountController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:chart_acounts-list|chart_acounts-create|chart_acounts-edit|chart_acounts-delete', ['only' => ['index','show']]);
         $this->middleware('permission:chart_acounts-create', ['only' => ['create','store']]);
         $this->middleware('permission:chart_acounts-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:chart_acounts-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $incomeItems = ChartItem::where('item_for','Revenue')->get();
        $expenseItems = ChartItem::where('item_for','Expense')->get();
        return view('admin.pages.accounts.chart-of-accounts',compact('incomeItems','expenseItems'));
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
            'item_name' => 'required',
            'item_for' => 'required',
            
        ]);
        $data = [
            'item_name'=>$request->item_name,
            'item_for'=>$request->item_for,
        ];
        ChartItem::create($data);
        return redirect(route('admin.chart_acounts.index'))->with('success', 'Data Insert Successfully');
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
    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            
		    $chartAccount = ChartItem::findOrFail($request->id);

            $view = view('admin.pages.accounts.chart-of-account-updateform', compact('chartAccount'))->render();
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
            'item_name' => 'required',
            'item_for' => 'required',
            
        ]);
        $data = [
            'item_name'=>$request->item_name,
            'item_for'=>$request->item_for,
        ];
        ChartItem::findOrFail($id)->update($data);
        return redirect(route('admin.chart_acounts.index'))->with('info', 'Data updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        ChartItem::findOrFail($id)->delete();
        return redirect(route('admin.chart_acounts.index'))->with('error', 'Data deleted Successfully');
    }
}
