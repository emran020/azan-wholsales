<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckDataController extends Controller
{
    public function checkData(Request $request)
    {
        $tableName = $request->table_name;
        $tableColum = $request->colum_name;
        $columValue = $request->colum_value;

        $result = DB::table($tableName)->where($tableColum, $columValue)->get();
        if (count($result) > 0) {
            return 1;
        } else {
            return 0;
        }
    }
    public function checkBrandName(Request $request)
    {
        $tableName = $request->table_name;
        $tableColum = $request->colum_name;
        $columValue = $request->colum_value;

        $result = DB::table($tableName)->where($tableColum, $columValue)->get();
        if (count($result) > 0) {
            return 1;
        } else {
            return 0;
        }
    }

    public function checkCustomerEmail(Request $request)
    {
        $tableName = $request->table_name;
        $tableColum = $request->colum_name;
        $columValue = $request->colum_value;

        $result = DB::table($tableName)->where($tableColum, $columValue)->get();
        if (count($result) > 0) {
            return 1;
        } else {
            return 0;
        }
    }
	public function checkResellerEmail(Request $request)
    {
        $tableName = $request->table_name;
        $tableColum = $request->colum_name;
        $columValue = $request->colum_value;

        $result = DB::table($tableName)->where($tableColum, $columValue)->get();
        if (count($result) > 0) {
            return 1;
        } else {
            return 0;
        }
    }

    public function checkSupplierEmail(Request $request)
    {
        $tableName = $request->table_name;
        $tableColum = $request->colum_name;
        $columValue = $request->colum_value;

        $result = DB::table($tableName)->where($tableColum, $columValue)->get();
        if (count($result) > 0) {
            return 1;
        } else {
            return 0;
        }
    }
}
