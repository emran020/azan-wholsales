<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\WholesalerRouting\ProductDedupReview;
use App\Services\WholesalerRouting\ProductDeduplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DedupReviewController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', ProductDedupReview::STATUS_PENDING);

        $reviews = ProductDedupReview::query()
            ->with(['wholesaler:id,name', 'suggestedMasterProduct:id,master_sku,title,upc_ean'])
            ->when($status !== 'ALL', fn ($q) => $q->where('status', $status))
            ->orderByDesc('confidence_score')
            ->paginate(25)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.dedup-reviews.index', compact('reviews', 'status'));
    }

    public function resolve(Request $request, ProductDedupReview $review, ProductDeduplicationService $dedup): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:link,create_new,reject'],
            'master_product_id' => ['nullable', 'uuid', 'exists:master_products,id'],
        ]);

        $dedup->resolveReview($review, $data['decision'], $data['master_product_id'] ?? null);

        return back()->with('success', "Review item [{$review->wholesaler_sku}] resolved ({$data['decision']}).");
    }
}
