<?php

declare(strict_types=1);

namespace App\Http\Controllers\WholesalerRouting;

use App\Http\Controllers\Controller;
use App\Models\WholesalerRouting\StockMovement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockMovementController extends Controller
{
    public function index(Request $request): View
    {
        $type = (string) $request->query('type', '');
        $ref = trim((string) $request->query('reference', ''));

        $movements = StockMovement::query()
            ->with(['wholesalerProduct.wholesaler:id,name', 'wholesalerProduct.masterProduct:id,master_sku,title'])
            ->when($type !== '', fn ($q) => $q->where('movement_type', $type))
            ->when($ref !== '', fn ($q) => $q->where('reference_id', 'like', "%{$ref}%"))
            ->latest('created_at')
            ->paginate(30)
            ->withQueryString();

        return view('admin.pages.wholesaler-routing.stock-movements.index', compact('movements', 'type', 'ref'));
    }
}
