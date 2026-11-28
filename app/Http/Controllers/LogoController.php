<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LogoController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:logo-list|logo-create|logo-edit|logo-delete', ['only' => ['index','show']]);
         $this->middleware('permission:logo-create', ['only' => ['create','store']]);
         $this->middleware('permission:logo-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:logo-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        return view('admin.pages.settings.logo.index');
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
