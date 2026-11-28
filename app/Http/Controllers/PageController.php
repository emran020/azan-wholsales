<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:pages-list|pages-create|pages-edit|pages-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:pages-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:pages-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:pages-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $data['pages'] = Page::with('files')->orderBy('id', 'DESC')->get();
        return view('admin.pages.frontend.sample_page.index', $data);
    }
    public function singleData($id)
    {
        return $data['edit'] = Page::find($id);
    }
    public function create()
    {
        return view('admin.pages.frontend.sample_page.create_or_edit');
    }
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'description' => 'required',
        ]);

        $page = [
            'title' => $request->title,
            'slug' => rand(3,9).'-'.Str::slug($request->title),
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
            'web_id' => $request->web_id,
            'status'=>1
        ];
        // return $page;
        Page::create($page);
        return redirect()->route('admin.page')->with('success', 'Data Created successfully!');

    }
    public function edit($id)
    {
        $data['edit'] = $this->singleData($id);
        return view('admin.pages.frontend.sample_page.create_or_edit',$data);
    }
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'description' => 'required',
        ]);

        $oldData = Page::find($id);

        $page = [
            'title' => $request->title,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'description' => $request->description,
            'web_id' => $request->web_id,
            'status'=>1
        ];

        // return $page;

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded image.
        $oldData->update($page);

        return redirect()->route('admin.page')->with('info', 'Data Updated Successfully!');
    }
    public function delete($id)
    {
        Page::destroy($id);
        return redirect()->back()->with('error', 'Data Deleted successfully!');
    }

    public function activeInactive(Request $request,$id)
    {
        Page::findOrFail($id)->update(array('status' =>$request->status));
        return redirect()->back() ->with('info', 'Status change successfully');
    }
}
