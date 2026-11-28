<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sales\StoreCustomerRefundRequest;
use App\Services\Sales\CustomerRefundService;
use Throwable;

class CustomerRefundStoreController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-create|returns-create');
    }

    /**
     * Handle the incoming request to store a new customer refund.
     */
    public function __invoke(StoreCustomerRefundRequest $request, CustomerRefundService $refundService)
    {
        try {
            $refund = $refundService->processRefund($request->validated(), auth()->id());

            $fundLabel = ($refund->fund_type === 'adjustment') ? 'Adjustment' : 'Refund';
            $message = "Customer {$fundLabel} #{$refund->refund_invoice} of ৳" . number_format($refund->customer_refund_amount, 2) . " processed successfully!";

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'         => true,
                    'message'        => $message,
                    'refund_invoice' => $refund->refund_invoice,
                    'voucher_url'    => route('admin.sales.customer_refunds.voucher_pdf', $refund->id),
                    'updated_id'     => $refund->order_id,
                ]);
            }

            $orderId = $refund->order_id;

            if ($request->filled('return_url')) {
                $returnUrl = $request->return_url;
                $urlParts  = parse_url($returnUrl);
                $query     = [];
                if (isset($urlParts['query'])) {
                    parse_str($urlParts['query'], $query);
                }
                $query['updated_id'] = $orderId;
                $path = $urlParts['path'] ?? '/admin/sales/list';
                $finalUrl = $path . '?' . http_build_query($query);
                return redirect($finalUrl)->with('success', $message);
            }

            $redirectUrl = 'admin/sales/list';
            if ($request->filled('warehouse_id_filter')) {
                $redirectUrl = 'admin/sales/warehouse/' . $request->warehouse_id_filter;
            } elseif ($request->filled('reseller_id_filter')) {
                $redirectUrl = 'admin/sales/resellersales/' . $request->reseller_id_filter;
            }

            $params = [];
            if ($request->filled('page')) {
                $params['page'] = $request->page;
            }
            if ($request->filled('search_keyword')) {
                $params['keyword'] = $request->search_keyword;
            }
            if ($request->filled('shop_filter')) {
                $params['shop'] = $request->shop_filter;
            }
            if ($request->filled('per_page_filter')) {
                $params['per_page'] = $request->per_page_filter;
            }
            $params['updated_id'] = $orderId;

            return redirect($redirectUrl . '?' . http_build_query($params))->with('success', $message);
        } catch (Throwable $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'status'  => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            $orderId = $request->order_id ?: $request->sales_id;

            if ($request->filled('return_url')) {
                $returnUrl = $request->return_url;
                $urlParts  = parse_url($returnUrl);
                $query     = [];
                if (isset($urlParts['query'])) {
                    parse_str($urlParts['query'], $query);
                }
                if ($orderId) {
                    $query['updated_id'] = $orderId;
                }
                $path = $urlParts['path'] ?? '/admin/sales/list';
                $finalUrl = $path . '?' . http_build_query($query);
                return redirect($finalUrl)->withInput()->with('error', 'Refund Error: ' . $e->getMessage());
            }

            $redirectUrl = 'admin/sales/list';
            if ($request->filled('warehouse_id_filter')) {
                $redirectUrl = 'admin/sales/warehouse/' . $request->warehouse_id_filter;
            } elseif ($request->filled('reseller_id_filter')) {
                $redirectUrl = 'admin/sales/resellersales/' . $request->reseller_id_filter;
            }

            $params = [];
            if ($request->filled('page')) {
                $params['page'] = $request->page;
            }
            if ($request->filled('search_keyword')) {
                $params['keyword'] = $request->search_keyword;
            }
            if ($request->filled('shop_filter')) {
                $params['shop'] = $request->shop_filter;
            }
            if ($request->filled('per_page_filter')) {
                $params['per_page'] = $request->per_page_filter;
            }
            if ($orderId) {
                $params['updated_id'] = $orderId;
            }

            return redirect($redirectUrl . '?' . http_build_query($params))->withInput()->with('error', 'Refund Error: ' . $e->getMessage());
        }
    }
}
