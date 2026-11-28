<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    function __construct()
    {
        $this->middleware('permission:blogs-list|blogs-create|blogs-edit|blogs-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:blogs-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:blogs-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:blogs-delete', ['only' => ['destroy']]);
    }
    public function index()
    {
        $blogs = Blog::with('files')->orderBy('id','DESC')->get();
        return view('admin.pages.frontend.blog.index', compact('blogs'));
    }

    public function create()
    {
        // using modal that's cause this method isn't used.
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required',
        ]);

        $blog = [
            'title' => $request->title,
            'url' => $request->url,
            'status' => $request->status,
        ];
        // return $blog;
        Blog::create($blog);
        return redirect()->route('admin.blogs.index')->with('success', 'Blog Created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {

        if ($request->ajax()) {
            $id = $request->id;
            $blog = Blog::findOrFail($id);
            $view = view('admin.pages.frontend.blog.updateform', compact('blog'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'url' => 'required',
        ]);

        $oldData = Blog::find($id);

        $blog = [
            'title' => $request->title,
            'url' => $request->url,
            'status' => $request->status,
        ];

        // return $warehouseData;

        // Model-instance update (not a query-builder mass update) so the
        // `saved` event fires and HasS3Upload picks up an uploaded image.
        $oldData->update($blog);

        return redirect()->route('admin.blogs.index')->with('info', 'Blog Updated Successfully!');
    }

    public function destroy($id)
    {
        // $blog = Blog::find($id);
        // if ($blog->image) {
        //     Storage::delete('public' . $blog->image);
        // }
        Blog::destroy($id);
        return redirect()->back()->with('error', 'Blog Deleted successfully!');
    }

    public function activeInactive(Request $request)
    {
        $this->validate($request, [
            'status' =>'required'
        ]);
        Blog::findOrFail($request->blog_id)->update(array('status' =>$request->status));
        return redirect()->back()
            ->with('info', 'BLog Status change successfully');
    }
}
