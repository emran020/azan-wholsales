<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transfer;
use App\Models\Warehouse;
use App\Services\Transfer\TransferCacheService;
use App\Services\Transfer\TransferService;
use Illuminate\Support\Facades\Redis;


class TransferEditController extends Controller
{

    public function __construct()
    {
        $this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }

    public TransferCacheService $transferCacheService;
    public function __invoke($id, TransferService $transferService, TransferCacheService  $transferCacheService)
    {
        $this->transferCacheService = $transferCacheService;

        try {
            $transfer = Transfer::with([
                'fromWarehouse:id,name',
                'toWarehouse:id,name',
            ])->find($id);

            if ($transfer->action == 'complete') {
                throw new \Exception("Transfer already completed");
            }

            $items = $this->loadOrBuildTransferItems($id, $transfer);
            $warehouses = Warehouse::where('status', 1)->orderBy('id', 'ASC')->get();

            $totalQuantity = array_sum(array_map(function ($item) {
                return isset($item['quantity']) ? (int) $item['quantity'] : 0;
            }, $items));


            return view('admin.pages.transfers.latest-edit-new', compact(
                'transfer',
                'items',
                'warehouses',
                'totalQuantity'
            ));
        } catch (\Throwable $e) {
            return redirect('admin/transfer')->withErrors([$e->getMessage()]);
        }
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
