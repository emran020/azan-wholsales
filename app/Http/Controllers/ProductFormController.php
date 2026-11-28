<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\ProductFormRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductFormController extends Controller
{
    public function __construct(private ProductFormRepositoryInterface $productFormRepository)
    {
        $this->middleware('permission:product-forms-list|product-forms-create|product-forms-edit|product-forms-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:product-forms-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:product-forms-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:product-forms-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $keyword      = $request->keyword ?? '';
        $per_page     = $request->per_page ?? 25;
        $productForms = $this->productFormRepository->all($keyword, $per_page);

        return view('admin.pages.settings.product_forms.index', compact('productForms', 'keyword', 'per_page'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:product_forms,name',
        ]);

        $this->productFormRepository->create([
            'name'           => $request->name,
            'name_bn'        => $request->name_bn,
            'description'    => $request->description,
            'description_bn' => $request->description_bn,
            'status'         => $request->status ?? 'active',
            'created_by'     => Auth::id(),
        ]);

        return redirect()->route('admin.product_forms.index')
            ->with('success', 'Product form created successfully!');
    }

    public function show($id)
    {
        //
    }

    public function edit(Request $request, $id)
    {
        if ($request->ajax()) {
            $productForm = $this->productFormRepository->findOrFail($id);
            $view        = view('admin.pages.settings.product_forms.updateform', compact('productForm'))->render();
            return response()->json(['html' => $view]);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:product_forms,name,' . $id,
        ]);

        $this->productFormRepository->update($id, [
            'name'           => $request->name,
            'name_bn'        => $request->name_bn,
            'description'    => $request->description,
            'description_bn' => $request->description_bn,
            'status'         => $request->status ?? 'active',
            'modified_by'    => Auth::id(),
        ]);

        return redirect()->route('admin.product_forms.index')
            ->with('info', 'Product form updated successfully!');
    }

    public function destroy($id)
    {
        $this->productFormRepository->delete($id);

        return redirect()->back()->with('error', 'Product form deleted successfully!');
    }

    public function statusToggle(Request $request)
    {
        $request->validate(['product_form_id' => 'required|exists:product_forms,id', 'status' => 'required']);

        $this->productFormRepository->update($request->product_form_id, ['status' => $request->status]);

        return redirect()->back()->with('info', 'Status updated successfully.');
    }
}
