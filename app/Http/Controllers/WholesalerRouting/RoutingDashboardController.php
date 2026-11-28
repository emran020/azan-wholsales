<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\WholesalerRouting\ApiLog;
use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\OrderRouting;
use App\Models\WholesalerRouting\ProductDedupReview;
use App\Models\WholesalerRouting\RoutedOrder;
use App\Models\WholesalerRouting\Wholesaler;
use Illuminate\View\View;

class RoutingDashboardController extends Controller
{
    public function index(): View
    {
        $since24h = now()->subHours(24);

        $routingStats = OrderRouting::query()
            ->where('created_at', '>=', $since24h)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'SUCCESS' THEN 1 ELSE 0 END) as ok, AVG(latency_ms) as avg_latency")
            ->first();

        $totalAttempts = (int) ($routingStats->total ?? 0);
        $successRate = $totalAttempts > 0 ? round(((int) $routingStats->ok / $totalAttempts) * 100, 1) : 100.0;

        $metrics = [
            'active_wholesalers' => Wholesaler::query()->where('status', Wholesaler::STATUS_ACTIVE)->count(),
            'master_skus' => MasterProduct::query()->where('is_active', true)->count(),
            'total_aggregated_stock' => (int) MasterProduct::query()->where('is_active', true)->sum('total_available_stock'),
            'pending_dedup' => ProductDedupReview::query()->where('status', ProductDedupReview::STATUS_PENDING)->count(),
            'routed_orders_total' => RoutedOrder::query()->count(),
            'review_required_orders' => RoutedOrder::query()->where('status', RoutedOrder::STATUS_REVIEW_REQUIRED)->count(),
            'failed_orders' => RoutedOrder::query()->where('status', RoutedOrder::STATUS_FAILED)->count(),
            'success_rate_24h' => $successRate,
            'avg_latency_ms' => (int) round((float) ($routingStats->avg_latency ?? 0)),
        ];

        $wholesalers = Wholesaler::query()
            ->withCount('wholesalerProducts')
            ->orderByDesc('priority_score')
            ->get();

        $recentOrders = RoutedOrder::query()
            ->with(['reseller:id,name', 'routings.wholesaler:id,name'])
            ->latest()
            ->limit(10)
            ->get();

        $recentApiErrors = ApiLog::query()
            ->where(fn ($q) => $q->where('status_code', '>=', 400)->orWhere('status_code', 0))
            ->latest('created_at')
            ->limit(10)
            ->get();

        return view('admin.pages.wholesaler-routing.dashboard', compact(
            'metrics',
            'wholesalers',
            'recentOrders',
            'recentApiErrors'
        ));
    }
}
