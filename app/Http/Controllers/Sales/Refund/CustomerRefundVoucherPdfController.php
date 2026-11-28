<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerRefundVoucherPdfController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-list|returns-list');
    }

    /**
     * Handle the incoming request to generate and stream the printable PDF refund voucher.
     */
    public function __invoke($id, CustomerRefundRepositoryInterface $refundRepository)
    {
        $refund = $refundRepository->findWithRelations((int) $id, [
            'order',
            'customer',
            'reseller',
            'warehouse',
            'creator',
        ]);

        $pdf = Pdf::loadView('admin.pages.sales.refund.voucher_pdf', compact('refund'));
        $pdf->setPaper('a5', 'landscape');

        return $pdf->stream("Refund_Voucher_{$refund->refund_invoice}.pdf");
    }
}
