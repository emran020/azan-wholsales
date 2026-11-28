<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Models\Transfer;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OnlineTransferPDFController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $transfers_query = Transfer::with([
            'transfer_items.product:id,name,sku',
            'fromWarehouse:id,name',
            'toWarehouse:id,name',
        ]);

        if ($request->filled('status')) {
            $transfers_query->where('online_transfer', $request->status);
        } else {
            $transfers_query->whereIn('online_transfer', [1, 2, 3]);
        }

        // Same filtering logic as OnlineTransferList Controller
        if (!$request->start_date && !$request->end_date && !$request->keyword) {
            $transfers_query->where('created_at', '>=', now()->subDays(1)->toDateString());
        }

        if ($request->keyword) {
            $keyword = $request->keyword;
            $searchId = $keyword;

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
            $transfers_query->where('warehouse_id', '!=', 1);
        }

        if ($request->to_warehouse_id) {
            $transfers_query->where('to_warehouse_id',  $request->to_warehouse_id);
        } elseif (!$request->keyword) {
            $transfers_query->where('to_warehouse_id', 1);
        }

        if ($request->start_date && !$request->keyword) {
            $transfers_query->where('created_at', '>=', $request->start_date);
        }
        if ($request->end_date && !$request->keyword) {
            $transfers_query->where('created_at', '<=', $request->end_date);
        }

        $transfers = $transfers_query->orderBy('id', 'DESC')->get();

        $pdf = Pdf::loadView('admin.pages.transfers.online-transfer-pdf', [
            'transfers' => $transfers,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date
        ]);

        return $pdf->download('online-transfer-list.pdf');
    }
}
