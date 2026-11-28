<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\WholesalerRouting\MasterProduct;
use App\Models\WholesalerRouting\WholesalerProduct;
use App\Services\WholesalerRouting\StockLedgerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasterCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $products = MasterProduct::query()
            ->with(['wholesalerProducts.wholesaler:id,name,status,health_score,priority_score'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where('master_sku', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('upc_ean', 'like', "%{$search}%");
            })
            ->orderByDesc('total_available_stock')
            ->paginate(25)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.catalog.index', compact('products', 'search'));
    }

    public function auditStock(Request $request, StockLedgerService $ledger): RedirectResponse
    {
        $data = $request->validate([
            'wholesaler_product_id' => ['required', 'uuid', 'exists:wholesaler_products,id'],
            'new_stock' => ['required', 'integer', 'min:0'],
            'notes' => ['required', 'string', 'max:255'],
        ]);

        $wp = WholesalerProduct::query()->findOrFail($data['wholesaler_product_id']);
        $ledger->manualAudit($wp, (int) $data['new_stock'], $data['notes']);

        return back()->with('success', "Stock audited for SKU [{$wp->wholesaler_sku}] -> {$data['new_stock']}.");
    }
}
