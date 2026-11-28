<?php

namespace App\Http\Controllers\Sales\Refund;

use App\Http\Controllers\Controller;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use Illuminate\Http\JsonResponse;

class CustomerRefundShowController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:customer-refunds-list|returns-list');
    }

    /**
     * Handle the incoming request to view specific refund details.
     */
    public function __invoke($id, CustomerRefundRepositoryInterface $refundRepository): JsonResponse
    {
        $refund = $refundRepository->findWithRelations((int) $id, [
            'order',
            'customer',
            'reseller',
            'warehouse',
            'creator',
            'return',
        ]);

        return response()->json([
            'status' => true,
            'data'   => $refund,
        ]);
    }
}
