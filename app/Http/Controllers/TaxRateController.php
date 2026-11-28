<?php

namespace App\Http\Controllers;

use App\Models\TaxRate;
use Illuminate\Http\Request;

class TaxRateController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:tax-list|tax-create|tax-edit|tax-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:tax-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:tax-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:tax-delete', ['only' => ['destroy']]);
    }

    public function index()
    {
        $taxes = TaxRate::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.tax.index', compact('taxes'));
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //    return $request->all();
        $taxData = [
            'name' => $request->name,
            'code' => $request->code,
            'rate' => $request->rate,
            'status' => 1,
        ];
        TaxRate::create($taxData);

        return redirect()->route('admin.tax.index')->with('success', 'Tax Rate Created successfully!');
    }


    public function show($id)
    {
        //
    }


    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $tax = TaxRate::findOrFail($id);
            $view = view('admin.pages.settings.tax.updateform', compact('tax'))->render();
            return response()->json(['html' => $view]);
        }
    }


    public function update(Request $request, $id)
    {
        $taxData = [
            'name' => $request->name,
            'code' => $request->code,
            'rate' => $request->rate,
        ];

        // return $taxData;
        TaxRate::where('id', $id)->update($taxData);

        return redirect()->route('admin.tax.index')->with('info', 'Brand Updated successfully!');
    }


    public function destroy($id)
    {
        TaxRate::destroy($id);
        return redirect()->back()->with('error', 'Tax Rate Deleted successfully!');
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' => 'required'
        ]);
        TaxRate::findOrFail($request->tax_id)->update(array('status' => $request->status));
        return redirect()->back()
            ->with('info', 'TaxRate Status change successfully');
    }
}
