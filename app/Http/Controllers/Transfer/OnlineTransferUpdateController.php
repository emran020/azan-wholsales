<?php

namespace App\Http\Controllers\Transfer;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStockMismatchRequest;
use App\Models\StockMismatch;
use App\Models\Transfer;
use Illuminate\Http\Request;


class OnlineTransferUpdateController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:transfer-edit', ['only' => ['__invoke']]);
    }
    public function __invoke($id, StoreStockMismatchRequest $request)
    {
        try {
            $transfer = Transfer::with('transfer_items')->find($id);
            $sendQuantity = (int) $request->send_quantity;
            $quantityReason = $request->quantity_reason;
            if ($transfer->quantity >= $sendQuantity) {
                Transfer::where('id', $id)
                    ->update([
                        'quantity_reason' => $quantityReason,
                        'send_quantity' => $sendQuantity
                    ]);

                $adjustQuantity = $transfer->quantity - $sendQuantity;
                $total = array_sum($request->quantity_issue);
                //dd($adjustQuantity, $total);
                if ($adjustQuantity != $total){
                    return back()
                        ->withInput()
                        ->with('error', 'Quantity Issue Details quantity is not matched send quantity.');
                }


                $productId = $transfer->transfer_items[0]->product_id;
                foreach ($request->quantity_issue as $type => $qty) {

                    if (empty($qty)) {
                        continue;
                    }
                    StockMismatch::updateOrCreate(
                        [
                            'transfer_id' => $transfer->id,
                            'product_id'  => $productId,
                            'reason_type' => $type,
                        ],
                        [
                            'quantity' => $qty,
                            'note'     => $request->issue_note[$type] ?? null,
                        ]
                    );
                }

                StockMismatch::where('transfer_id', $transfer->id)
                    ->where('product_id', $productId)
                    ->whereNotIn('reason_type', array_keys($request->quantity_issue ?? []))
                    ->delete();
            }

            return redirect()
                ->route('admin.transfer.online-transfer', [
                    'updated_id' => $id,
                    'per_page' => $request->per_page,
                    'warehouse_id' => $request->warehouse_id,
                    'to_warehouse_id' => $request->to_warehouse_id,
                    'status' => $request->status,
                    'start_date' => $request->start_date,
                    'end_date' => $request->end_date,
                    'keyword' => $request->keyword,
                ])
                ->with('success', 'Transfer updated Successfully!!!');
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }
    }
}
