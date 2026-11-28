<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\Warehouse;
use App\Services\Transfer\TransferCacheService;
use App\Services\Transfer\TransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redis;


class OnlineTransferList extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:online-transfer-list', ['only' => ['__invoke']]);
    }

    public TransferCacheService $transferCacheService;
    public function __invoke(Request $request)
    {
        $per_page = $request->per_page ?: 100;

        $transfers_query = Transfer::with([
            'transfer_items.product:id,name,sku',
            'fromWarehouse:id,name',
            'toWarehouse:id,name',
        ]);

        $status = $request->status;
        if ($request->filled('status')) {
            $transfers_query->where('online_transfer', $request->status);
        } else {
            $transfers_query->whereIn('online_transfer', [1, 2, 3]);
        }



        // Default to last 2 days if no date filters are provided
        if (!$request->start_date && !$request->end_date && !$request->keyword) {
            $transfers_query->where('created_at', '>=', now()->subDays(1)->toDateString());
        }

        if ($request->keyword) {
            $keyword = $request->keyword;
            $searchId = $keyword;

            // Handle TRF-YYYYMMDD-ID format or padded ID (e.g., 009537)
            if (preg_match('/TRF-\d{8}-(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            } elseif (preg_match('/^0+(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            }

            $transfers_query->where(function ($q) use ($keyword, $searchId) {
                $q->where('id', 'LIKE', "%" . $searchId . '%')
                    ->orWhere('reference_no', 'LIKE', "%" . $keyword . '%');
            });
        }
        if ($request->warehouse_id) {
            $transfers_query->where('warehouse_id',  $request->warehouse_id);
        } elseif (!$request->keyword) {
            // Exclude Online Sales from From Warehouse by default since it's the destination
            $transfers_query->where('warehouse_id', '!=', 1);
        }

        if ($request->to_warehouse_id) {
            $transfers_query->where('to_warehouse_id',  $request->to_warehouse_id);
        } elseif (!$request->keyword) {
            // Force Online Sales as destination by default as per UI restriction
            $transfers_query->where('to_warehouse_id', 1);
        }
        if ($request->start_date && !$request->keyword) {
            $transfers_query->where('created_at', '>=', $request->start_date);
        }
        if ($request->end_date && !$request->keyword) {
            $transfers_query->where('created_at', '<=', $request->end_date);
        }

        $pagination_per_page = $per_page;
        if ($per_page === 'all') {
            $pagination_per_page = (clone $transfers_query)->count() ?: 1000000;
        }

        $transfers = $transfers_query->orderBy('id', 'DESC')
            ->paginate($pagination_per_page)
            ->withQueryString();

        $report_total_query = Transfer::query()
            ->join('transfer_items', 'transfers.id', '=', 'transfer_items.transfer_id')
            ->selectRaw('SUM(transfer_items.unit_quantity) as total_quantity');

        if ($status) {
            $report_total_query->where('online_transfer', $status);
        } else {
            $report_total_query->whereIn('online_transfer', [1, 2, 3]);
        }

        if (!$request->start_date && !$request->end_date && !$request->keyword) {
            $report_total_query->where('transfers.created_at', '>=', now()->subDays(1)->toDateString());
        }

        if ($request->keyword) {
            $keyword = $request->keyword;
            $searchId = $keyword;

            if (preg_match('/TRF-\d{8}-(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            } elseif (preg_match('/^0+(\d+)/', $keyword, $matches)) {
                $searchId = (int)$matches[1];
            }

            $report_total_query->where(function ($q) use ($keyword, $searchId) {
                $q->where('transfers.id', 'LIKE', "%" . $searchId . '%')
                    ->orWhere('transfers.reference_no', 'LIKE', "%" . $keyword . '%');
            });
        }
        if ($request->warehouse_id) {
            $report_total_query->where('transfers.warehouse_id', $request->warehouse_id);
        } else {
            $report_total_query->where('transfers.warehouse_id', '!=', 1);
        }

        if ($request->to_warehouse_id) {
            $report_total_query->where('transfers.to_warehouse_id', $request->to_warehouse_id);
        } else {
            $report_total_query->where('transfers.to_warehouse_id', 1);
        }
        if ($request->start_date && !$request->keyword) {
            $report_total_query->where('transfers.created_at', '>=', $request->start_date);
        }
        if ($request->end_date && !$request->keyword) {
            $report_total_query->where('transfers.created_at', '<=', $request->end_date);
        }

        $report_total_quantity = $report_total_query->value('total_quantity') ?? 0;

        $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

        return view('admin.pages.transfers.online-transfer', compact('transfers', 'per_page', 'report_total_quantity', 'warehouses'));
    }

    public function loadOrBuildTransferItems($id, $transfer)
    {
        $hashKey  = $this->transferCacheService->transferUpdateKey($id);

        if (Redis::exists($hashKey)) {
            Redis::expire($hashKey, 3600);
            return array_map(function ($i) {
                return json_decode($i, true);
            }, Redis::hgetall($hashKey));
        }


        $this->storeItemsInRedis($hashKey, $transfer);

        return array_map(function ($i) {
            return json_decode($i, true);
        }, Redis::hgetall($hashKey));
    }

    protected function storeItemsInRedis(string $hashKey, Transfer $transfer): void
    {
        foreach ($transfer->transfer_items as $key => $item) {
            $item['warehouse_id'] = $transfer->warehouse_id;
            $data = $this->prepareItemData($key, $item);
            Redis::hset($hashKey, $item->product_id, json_encode($data));
        }

        Redis::expire($hashKey, 3600);
    }

    protected function prepareItemData($key, $item): array
    {
        $product = Product::with([
            'productPrice' => function ($q) use ($item) {
                $q->where('warehouse_id', $item['warehouse_id']);
                    $q->whereNull('deleted_at');
            }
        ])->findOrFail($item["product_id"]);

        return [
            "transfer_id"         => $item->transfer_id,
            "product_id"          => $item->product_id,
            "name"                => $product->name,
            "sku"                 => $product->sku,
            "available_quantity"  => $product->productPrice->quantity,
            "quantity"            => $item->unit_quantity,
            "transfer_key"        => $key + 1,
        ];
    }
}
