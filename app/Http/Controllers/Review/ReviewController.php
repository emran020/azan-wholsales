<?php

namespace App\Http\Controllers\Review;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class ReviewController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:review-list|review-create|review-edit|review-delete', ['only' => ['index', 'show']]);
        $this->middleware('permission:review-create', ['only' => ['create', 'store']]);
        $this->middleware('permission:review-edit', ['only' => ['edit', 'update']]);
        $this->middleware('permission:review-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Review::with(['product:id,name,sku', 'customer:id,name,phone,email']);

        // Filter by Customer
        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        // Filter by Product
        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        // Filter by Rating
        if ($request->filled('rating')) {
            $query->where('rating', (int) $request->rating);
        }

        // Filter by Website
        if ($request->filled('web_id')) {
            $query->where('web_id', (int) $request->web_id);
        }

        // Filter by Status
        if ($request->filled('status') && in_array((string) $request->status, ['0', '1'], true)) {
            $query->where('status', (int) $request->status);
        }

        // Filter by Date Range (review_date)
        if ($request->filled('start_date')) {
            $query->whereDate('review_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('review_date', '<=', $request->end_date);
        }

        // Keyword Search (Customer Name, Description, Product Name/SKU)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', '%' . $search . '%')
                            ->orWhere('sku', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', '%' . $search . '%')
                            ->orWhere('phone', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    });
            });
        }

        // Summary statistics for current filter scope
        $statsQuery = clone $query;
        $data['stats'] = [
            'total'       => (clone $statsQuery)->count(),
            'published'   => (clone $statsQuery)->where('status', 1)->count(),
            'unpublished' => (clone $statsQuery)->where('status', 0)->count(),
            'avg_rating'  => round((float) ((clone $statsQuery)->avg('rating') ?? 0), 1),
        ];

        $data['reviews'] = $query->orderBy('review_date', 'desc')->orderBy('id', 'desc')->paginate($perPage);

        // Preload selected product & customer for filter dropdown persistence
        $data['selectedProduct'] = $request->filled('product_id')
            ? Product::select('id', 'name', 'sku')->find($request->product_id)
            : null;

        $data['selectedCustomer'] = $request->filled('customer_id')
            ? Customer::select('id', 'name', 'phone')->find($request->customer_id)
            : null;

        return view('admin.pages.reviews.index', $data);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'product_id'    => 'required|integer',
            'customer_id'   => 'required|integer',
            'customer_name' => 'required|string',
            'web_id'        => 'required|integer',
            'description'   => 'required|string',
            'rating'        => 'required|integer|min:1|max:5',
        ]);

        $existingReview = Review::where('product_id', $request->product_id)
            ->where('customer_id', $request->customer_id)
            ->where('web_id', $request->web_id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->withErrors([
                'error' => 'Already submitted a review for this product on ' . ($request->web_id == 1 ? 'Saverspharma.com' : 'Eurasiasupplies.com') . ' by selected customer.',
            ]);
        }

        $data = $request->only([
            'product_id',
            'customer_id',
            'customer_name',
            'web_id',
            'description',
            'rating',
        ]);
        $data['description'] = strip_tags($data['description']);
        $data['review_date'] = $request->filled('review_date') ? $request->review_date : now()->toDateString();
        $data['status'] = true;

        Review::create($data);
        return redirect()->back()->with('success', 'Review submitted successfully.');
    }

    public function edit(int $id): JsonResponse
    {
        $review = Review::with(['product:id,name,sku', 'customer:id,name,phone'])->findOrFail($id);
        return response()->json([
            'id'            => $review->id,
            'product_id'    => $review->product_id,
            'product_name'  => $review->product->name ?? '',
            'customer_id'   => $review->customer_id,
            'customer_name' => $review->customer_name,
            'web_id'        => $review->web_id,
            'description'   => strip_tags($review->description),
            'rating'        => $review->rating,
            'review_date'   => $review->review_date,
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'product_id'    => 'required|integer',
            'customer_id'   => 'required|integer',
            'customer_name' => 'required|string',
            'web_id'        => 'required|integer',
            'description'   => 'required|string',
            'rating'        => 'required|integer|min:1|max:5',
        ]);

        $review = Review::findOrFail($id);

        $review->update([
            'product_id'    => $request->product_id,
            'customer_id'   => $request->customer_id,
            'customer_name' => $request->customer_name,
            'web_id'        => $request->web_id,
            'description'   => strip_tags($request->description),
            'rating'        => $request->rating,
            'review_date'   => $request->filled('review_date') ? $request->review_date : ($review->review_date ?: now()->toDateString()),
        ]);

        return redirect()->back()->with('success', 'Review updated successfully.');
    }

    public function statusChange(int $id): RedirectResponse
    {
        $review = Review::findOrFail($id);
        $review->status = !$review->status; // toggle: 1 -> 0, 0 -> 1
        $review->save();
        return back()->with('success', 'Review status updated successfully.');
    }

    public function destroy($id): RedirectResponse
    {
        Review::destroy($id);
        return redirect()->back()->with('success', 'Review deleted successfully.');
    }

    public function productSearch(Request $request): JsonResponse
    {
        $search = trim((string) $request->q);
        $products = Product::when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('sku', 'like', '%' . $search . '%');
                });
            })
            ->select('id', 'name', 'sku')
            ->orderBy('name')
            ->limit(25)
            ->get();

        return response()->json($products->map(function ($product) {
            $label = $product->sku ? "{$product->name} ({$product->sku})" : $product->name;
            return [
                'id'   => $product->id,
                'text' => $label,
                'name' => $product->name,
            ];
        }));
    }

    public function customerSearch(Request $request): JsonResponse
    {
        $search = trim((string) $request->q);
        $customers = Customer::when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->select('id', 'name', 'phone')
            ->orderBy('name')
            ->limit(25)
            ->get();

        return response()->json($customers->map(function ($customer) {
            $label = $customer->phone ? "{$customer->name} ({$customer->phone})" : $customer->name;
            return [
                'id'   => $customer->id,
                'text' => $label,
                'name' => $customer->name,
            ];
        }));
    }
}
