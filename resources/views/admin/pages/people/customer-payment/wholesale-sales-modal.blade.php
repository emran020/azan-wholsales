<div class="modal-header">
    <h4 class="modal-title w-100 font-weight-bold">Sales Split by Payment</h4>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">&times;</span>
    </button>
</div>
<div class="modal-body">
    <p>Reference: <strong>{{ $wholesalePayment->reference_no ?? 'N/A' }}</strong></p>
    <p>Total Amount: <strong>{{ number_format($wholesalePayment->amount, 2) }}</strong></p>
    <p>Date: <strong>{{ $wholesalePayment->date }}</strong></p>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-condensed">
            <thead>
                <tr>
                    <th>SL</th>
                    <th>Order ID</th>
                    <th>Date</th>
                    <th>Warehouse</th>
                    <th>Amount</th>
                    <th>Paid By</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($wholesalePayment->customer_payments as $index => $payment)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">
                            @if ($payment->order)
                                ORD-{{ date('Ymd', strtotime($payment->order->order_date)) . '-' . sprintf('%07d', $payment->order->id) }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td class="text-center">{{ $payment->date }}</td>
                        <td class="text-center">
                            {{ $payment->order?->warehouse?->name ? ucfirst($payment->order->warehouse->name) : 'N/A' }}
                        </td>
                        <td class="text-right">{{ number_format($payment->amount, 2) }}</td>
                        <td class="text-center">{{ ucfirst($payment->paid_by ?? 'N/A') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No sales found</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="active">
                    <th colspan="4" class="text-right">Total :</th>
                    <th class="text-right">{{ number_format($wholesalePayment->customer_payments->sum('amount'), 2) }}
                    </th>
                    <th></th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>