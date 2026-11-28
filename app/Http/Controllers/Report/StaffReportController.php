<?php

namespace App\Http\Controllers\Report;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffReportController extends Controller
{
    public function getStaffReport()
    {
        $data['staff'] = User::where('is_deleted', 0)->orderby('name', 'ASC')->get();
        return view('admin.pages.reports.staff.staff-report', compact('data'));
    }
}
