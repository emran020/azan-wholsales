<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Jobs\WholesalerRouting\SyncWholesalerCatalogJob;
use App\Models\WholesalerRouting\Wholesaler;
use App\Models\WholesalerRouting\WholesalerProduct;
use App\Services\WholesalerRouting\Adapters\WholesalerAdapterManager;
use App\Services\WholesalerRouting\StockLedgerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InternalWholesalerSyncController extends Controller
{
    public function __construct(
        private readonly WholesalerAdapterManager $adapters,
        private readonly StockLedgerService $ledger,
    ) {
    }

    public function triggerSync(Request $request, string $id): JsonResponse
    {
        $wholesaler = Wholesaler::query()->where('id', $id)->orWhere('slug', $id)->first();
        if (! $wholesaler) {
            return response()->json(['success' => false, 'message' => 'Wholesaler not found.'], 404);
        }

        SyncWholesalerCatalogJob::dispatch($wholesaler->id, $request->boolean('full', false));

        return response()->json([
            'success' => true,
            'wholesaler_id' => $wholesaler->id,
            'message' => 'Wholesaler sync job queued.',
        ], 202);
    }

    public function ingestWebhook(Request $request, string $wholesalerSlug): JsonResponse
    {
        $wholesaler = Wholesaler::query()
            ->where('slug', $wholesalerSlug)
            ->where('status', Wholesaler::STATUS_ACTIVE)
            ->first();

        if (! $wholesaler) {
            return response()->json(['success' => false, 'message' => 'Unknown or inactive wholesaler.'], 404);
        }

        $adapter = $this->adapters->resolve($wholesaler);
        if (! $adapter->verifyWebhook($wholesaler, $request)) {
            return response()->json(['success' => false, 'message' => 'Invalid webhook signature.'], 401);
        }

        $updates = $adapter->parseWebhook($wholesaler, $request);
        $processed = 0;

        foreach ($updates as $update) {
            $wp = WholesalerProduct::query()
                ->where('wholesaler_id', $wholesaler->id)
                ->where('wholesaler_sku', $update->wholesalerSku)
                ->first();

            if (! $wp) {
                continue;
            }

            if ($update->wholesalePrice !== null && (float) $wp->wholesale_price !== $update->wholesalePrice) {
                $wp->forceFill([
                    'previous_wholesale_price' => $wp->wholesale_price,
                    'wholesale_price' => $update->wholesalePrice,
                ])->save();
            }

            $this->ledger->syncStock($wp, $update->currentStock, 'webhook:'.$wholesalerSlug, 'webhook', 'Real-time wholesaler webhook update');
            $processed++;
        }

        $wholesaler->forceFill(['last_synced_at' => now()])->save();

        return response()->json([
            'success' => true,
            'processed' => $processed,
        ]);
    }
}
