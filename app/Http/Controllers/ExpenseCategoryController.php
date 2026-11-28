<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class ExpenseCategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:expense_categories-list|expense_categories-create|expense_categories-edit|expense_categories-delete', ['only' => ['index','show']]);
         $this->middleware('permission:expense_categories-create', ['only' => ['create','store']]);
         $this->middleware('permission:expense_categories-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:expense_categories-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $expensecat = ExpenseCategory::orderBy('id', 'DESC')->get();
        return view('admin.pages.settings.expensecategory.index', compact('expensecat'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            
            'code' => 'required',
            'name' => 'required',
        ]);

        $expCat = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        
        ExpenseCategory::create($expCat);
        return redirect()->route('admin.expense_categories.index')->with('success','Expense Category Created Successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
		    $expCat = ExpenseCategory::findOrFail($id);
            $view = view('admin.pages.settings.expensecategory.updateform', compact('expCat'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        
        $expCat = [
            'code' => $request->code,
            'name' => $request->name,
        ];

        ExpenseCategory::where('id', $id)->update($expCat);
        return redirect()->route('admin.expense_categories.index')->with('info','Expense Category Updated Successfully!');
    }

    public function destroy($id)
    {
        ExpenseCategory::destroy($id);
        return redirect()->back()->with('error','Expense Category Deleted successfully!');
    }
}
