<?php

namespace App\Http\Controllers;

use App\Models\ChartItem;
use App\Models\Expense;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:expense-list|expense-create|expense-edit|expense-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:expense-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:expense-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:expense-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $expenseItems = ChartItem::orderBy('id', 'DESC')->where('item_for', 'Expense')->get();
        $warehouses = Warehouse::all();
        return view('admin.pages.accounts.expense', compact('expenseItems','warehouses'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        // return $request->all();
        $this->validate($request, [
            'expense_date'      => 'required|date',
            'warehouse_id'      => 'required',
            'expense_source'    => 'required|array',
            'expense_source.*'  => 'required',
            'expense_name_id'   => 'required|array',
            'expense_name_id.*' => 'required',
            'transection_type'  => 'required|array',
            'transection_type.*' => 'required',
            'expense_des'       => 'nullable|array',
            'expense_des.*'     => 'nullable',
            'expense_amount'    => 'required|array',
            'expense_amount.*'  => 'required|numeric|min:0.01',
        ]);

        foreach ($request->expense_source as $key => $value) {
            if ($request->expense_source[$key] == 'others') {
                $data = [
                    'expense_date' => $request->expense_date,
                    'warehouse_id' => $request->warehouse_id,
                    'web_id' => $request->web_id,
                    'expense_source' => $request->expense_source[$key],
                    'expense_source_name' => $request->expense_source_name[$key],
                    'expense_name_id' => $request->expense_name_id[$key],
                    'transection_type' => $request->transection_type[$key],
                    'check_number' => $request->check_number[$key] ? $request->check_number[$key] : '',
                    'expense_des' => $request->expense_des[$key],
                    'expense_amount' => $request->expense_amount[$key],
                ];
            } else {
                $data = [
                    'expense_date' => $request->expense_date,
                    'warehouse_id' => $request->warehouse_id,
                    'web_id' => $request->web_id,
                    'expense_source' => $request->expense_source[$key],
                    'expense_source_id' => $request->expense_source_id[$key],
                    'expense_source_name' => $request->expense_source_nameByid[$key],
                    'expense_name_id' => $request->expense_name_id[$key],
                    'transection_type' => $request->transection_type[$key],
                    'check_number' => $request->check_number[$key] ? $request->check_number[$key] : '',
                    'expense_des' => $request->expense_des[$key],
                    'expense_amount' => $request->expense_amount[$key],
                ];
            }
            // return $data;
            Expense::create($data);
        }



        return redirect()->route('admin.expense.index')->with('success', 'Data Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        //
    }

    public function update(Request $request, $id)
    {
        //
    }

    public function destroy($id)
    {
        //
    }

    public function getData(Request $request)
    {
        $tableName = $request->expense_source;
        $searchTerm = $request->term;

        $query = DB::table($tableName)->select('id', 'name')->latest();

        if ($searchTerm) {
            $query->where('name', 'LIKE', '%' . $searchTerm . '%');
        }

        $data['result'] = $query->limit(25)->get();
        return response()->json($data);
    }

    public function getDataById(Request $request)
    {
        $tableName = $request->expense_source;
        $id = $request->expense_source_id;

        $data = DB::table($tableName)->where('id', $id)->select('name')->first();
        return response()->json($data);
    }

    public function getExpenseNameById(Request $request)
    {
        $id = $request->expense_name_id;

        $data = ChartItem::where('id', $id)->select('item_name')->first();
        return response()->json($data);
    }
}
