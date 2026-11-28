<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:notifications-list|notifications-create|notifications-edit|notifications-delete', ['only' => ['index','show']]);
         $this->middleware('permission:notifications-create', ['only' => ['create','store']]);
         $this->middleware('permission:notifications-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:notifications-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        return view('admin.pages.notifications.index');
    }

    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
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
}
