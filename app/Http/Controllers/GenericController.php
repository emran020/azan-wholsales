<?php

namespace App\Http\Controllers;

use App\Repositories\Contracts\GenericRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class GenericController extends Controller
{
    public function __construct(private GenericRepositoryInterface $genericRepository)
    {
        $this->middleware('permission:generics-list|generics-create|generics-edit|generics-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:generics-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:generics-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:generics-edit|medicine-products-edit|products-edit', ['only' => ['assignCategories']]);
        $this->middleware('permission:generics-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $keyword  = $request->keyword ?? '';
        $per_page = $request->per_page ?? 25;
        $generics = $this->genericRepository->all($keyword, $per_page);

        return view('admin.pages.settings.generics.index', compact('generics', 'keyword', 'per_page'));
    }

    public function create()
    {
        return view('admin.pages.settings.generics.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:generics,name',
        ]);

        $this->genericRepository->create([
            'name'               => $request->name,
            'overview'           => $request->overview,
            'quick_tips'         => $request->quick_tips,
            'safety_advices'     => $request->safety_advices,
            'question_answer'    => $request->question_answer,
            'brief_description'  => $request->brief_description,
            'overview_bn'        => $request->overview_bn,
            'quick_tips_bn'      => $request->quick_tips_bn,
            'safety_advices_bn'  => $request->safety_advices_bn,
            'brief_description_bn' => $request->brief_description_bn,
            'question_answer_bn' => $request->question_answer_bn,
            'is_controlled'      => $request->boolean('is_controlled'),
            'is_antibiotics'     => $request->boolean('is_antibiotics'),
            'status'             => $request->status ?? 'inactive',
            'approval_status'    => $request->approval_status ?? 'new',
            'created_by'         => Auth::id(),
        ]);

        return redirect()->route('admin.generics.index')
            ->with('success', 'Generic created successfully!');
    }

    public function show(Request $request, $id)
    {
        $generic = $this->genericRepository->findOrFail((int) $id);
        $keyword = trim((string) $request->input('keyword', ''));
        $products = $this->genericRepository->productsForGeneric((int) $generic->id, $keyword, 15);
        $categories = $this->genericRepository->activeCategories();
        $assignedCategoryIds = $this->genericRepository->assignedCategoryIdsForGeneric((int) $generic->id);
        $assignedProductIds = $this->genericRepository->productIdsInCategoryProduct((int) $generic->id);

        if ($request->ajax() || $request->wantsJson()) {
            $html = view(
                'admin.pages.settings.generics.partials.products_modal_body',
                compact('generic', 'products', 'categories', 'assignedCategoryIds', 'assignedProductIds', 'keyword')
            )->render();

            return response()->json([
                'generic_id'            => $generic->id,
                'generic_name'          => $generic->name,
                'total'                 => $products->total(),
                'assigned_category_ids' => $assignedCategoryIds,
                'assigned_product_ids'  => $assignedProductIds,
                'html'                  => $html,
            ]);
        }

        return redirect()->route('admin.generics.index');
    }

    public function edit(Request $request, $id)
    {
        $generic = $this->genericRepository->findOrFail($id);

        if ($request->ajax()) {
            $view = view('admin.pages.settings.generics.edit', compact('generic'))->render();
            return response()->json(['html' => $view]);
        }

        return view('admin.pages.settings.generics.edit', compact('generic'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:generics,name,' . $id,
        ]);

        $this->genericRepository->update($id, [
            'name'               => $request->name,
            'overview'           => $request->overview,
            'quick_tips'         => $request->quick_tips,
            'safety_advices'     => $request->safety_advices,
            'question_answer'    => $request->question_answer,
            'brief_description'  => $request->brief_description,
            'overview_bn'        => $request->overview_bn,
            'quick_tips_bn'      => $request->quick_tips_bn,
            'safety_advices_bn'  => $request->safety_advices_bn,
            'brief_description_bn' => $request->brief_description_bn,
            'question_answer_bn' => $request->question_answer_bn,
            'is_controlled'      => $request->boolean('is_controlled'),
            'is_antibiotics'     => $request->boolean('is_antibiotics'),
            'status'             => $request->status ?? 'inactive',
            'approval_status'    => $request->approval_status ?? 'new',
            'modified_by'        => Auth::id(),
            'modified_at'        => now(),
        ]);

        return redirect()->route('admin.generics.index')
            ->with('info', 'Generic updated successfully!');
    }

    public function destroy($id)
    {
        $this->genericRepository->delete($id);

        return redirect()->back()->with('error', 'Generic deleted successfully!');
    }

    public function statusToggle(Request $request)
    {
        $request->validate(['generic_id' => 'required|exists:generics,id', 'status' => 'required']);

        $this->genericRepository->update($request->generic_id, ['status' => $request->status]);

        return redirect()->back()->with('info', 'Status updated successfully.');
    }

    public function assignCategories(Request $request, $id)
    {
        $generic = $this->genericRepository->findOrFail((int) $id);
        $currentlyAssignedProductIds = $this->genericRepository->productIdsInCategoryProduct((int) $generic->id);
        $incomingProductIds = $request->input('product_ids', []);
        $hasIncomingProducts = is_array($incomingProductIds) && count($incomingProductIds) > 0;
        $allowUncheckAll = ! $hasIncomingProducts && $currentlyAssignedProductIds !== [];

        $validated = $request->validate(
            [
                'category_id'   => $allowUncheckAll
                    ? ['nullable', 'array']
                    : ['required', 'array', 'min:1'],
                'category_id.*' => [
                    'required',
                    'integer',
                    Rule::exists('categories', 'id')->where(
                        fn ($query) => $query->where('status', 1)->whereNull('deleted_at')
                    ),
                ],
                'product_ids'   => $allowUncheckAll
                    ? ['nullable', 'array']
                    : ['required', 'array', 'min:1'],
                'product_ids.*' => [
                    'required',
                    'integer',
                    Rule::exists('products', 'id')->where(
                        fn ($query) => $query->where('generic_id', $generic->id)->whereNull('deleted_at')
                    ),
                ],
            ],
            [
                'category_id.required' => 'Please select at least one category.',
                'category_id.array'    => 'Invalid category selection.',
                'category_id.min'      => 'Please select at least one category.',
                'category_id.*.exists' => 'One or more selected categories are invalid or inactive.',
                'product_ids.required' => 'Please select at least one product.',
                'product_ids.array'    => 'Invalid product selection.',
                'product_ids.min'      => 'Please select at least one product.',
                'product_ids.*.exists' => 'One or more selected products do not belong to this generic.',
            ]
        );

        $categoryIds = $validated['category_id'] ?? [];
        $productIds = $validated['product_ids'] ?? [];

        $syncResult = $this->genericRepository->syncCategoriesForGenericProducts(
            (int) $generic->id,
            $categoryIds,
            $productIds
        );

        $insertedCount = $syncResult['inserted'];
        $deletedCount = $syncResult['deleted'];
        $skippedCount = $syncResult['skipped'];
        $genericInsertedCount = $syncResult['generic_inserted'] ?? 0;
        $genericDeletedCount = $syncResult['generic_deleted'] ?? 0;
        $alreadyAssigned = $insertedCount === 0
            && $deletedCount === 0
            && $genericInsertedCount === 0
            && $genericDeletedCount === 0;

        $categoryCount = count(array_unique(array_map('intval', $categoryIds)));
        $productCount = count(array_unique(array_map('intval', $productIds)));

        if ($alreadyAssigned) {
            $message = 'All selected category(ies) are already assigned to this generic and its selected product(s). Duplicate entries were prevented.';
        } elseif ($productCount === 0 && ($deletedCount > 0 || $genericDeletedCount > 0)) {
            $message = "Removed {$deletedCount} product category link(s) and cleared generic categories successfully.";
        } elseif ($insertedCount > 0 && $deletedCount > 0) {
            $message = "Updated categories successfully ({$insertedCount} link(s) added, {$deletedCount} unchecked/removed link(s) deleted).";
        } elseif ($deletedCount > 0 || $genericDeletedCount > 0) {
            $message = "Removed {$deletedCount} unchecked/deselected category link(s) successfully.";
        } elseif ($insertedCount === 0 && $genericInsertedCount > 0) {
            $message = "Synced {$genericInsertedCount} category(ies) to generic [{$generic->name}] successfully.";
        } elseif ($skippedCount > 0) {
            $message = "Assigned {$insertedCount} new category-product link(s) successfully ({$skippedCount} existing duplicate(s) skipped).";
        } else {
            $message = "Assigned {$categoryCount} category(ies) to {$productCount} product(s) successfully ({$insertedCount} link(s) added).";
        }

        if ($request->ajax() || $request->wantsJson()) {
            $keyword = trim((string) $request->input('keyword', ''));
            $products = $this->genericRepository->productsForGeneric((int) $generic->id, $keyword, 15);
            $categories = $this->genericRepository->activeCategories();
            $assignedCategoryIds = $this->genericRepository->assignedCategoryIdsForGeneric((int) $generic->id);
            $assignedProductIds = $this->genericRepository->productIdsInCategoryProduct((int) $generic->id);
            $html = view(
                'admin.pages.settings.generics.partials.products_modal_body',
                compact('generic', 'products', 'categories', 'assignedCategoryIds', 'assignedProductIds', 'keyword')
            )->render();

            return response()->json([
                'status'                 => true,
                'already_assigned'       => $alreadyAssigned,
                'message'                => $message,
                'inserted_count'         => $insertedCount,
                'deleted_count'          => $deletedCount,
                'skipped_count'          => $skippedCount,
                'generic_inserted_count' => $genericInsertedCount,
                'generic_deleted_count'  => $genericDeletedCount,
                'assigned_category_ids'  => $assignedCategoryIds,
                'assigned_product_ids'   => $assignedProductIds,
                'html'                   => $html,
            ]);
        }

        return redirect()->route('admin.generics.index')->with('success', $message);
    }
}
