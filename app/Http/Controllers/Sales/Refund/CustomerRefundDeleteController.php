<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Throwable;

class CustomerRefundDeleteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-delete|returns-delete');
    }

    /**
     * Handle the incoming request to soft-delete a refund record.
     */
    public function __invoke($id, CustomerRefundRepositoryInterface $refundRepository)
    {
        try {
            $refund = $refundRepository->findOrFail((int) $id);
            $invoice = $refund->refund_invoice;
            $refundRepository->delete((int) $id);

            return redirect()->back()->with('success', "Refund #{$invoice} deleted successfully.");
        } catch (Throwable $e) {
            return redirect()->back()->with('error', 'Failed to delete refund: ' . $e->getMessage());
        }
    }
}
