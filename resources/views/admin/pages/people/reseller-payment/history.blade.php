<div class="table-responsive" style="max-height: 550px; overflow-y: auto;">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="primary">
                <th>SL</th>
                <th>Payment Date</th>
                <th>Order ID</th>
                <th>Amount</th>
                <th>Paid Method</th>
            </tr>
        </thead>
        <tbody>
            @forelse($allPayments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment['payment_date'] ?? 'N/A' }}</td>
                    <td>{{ $payment['reference_no'] ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($payment['amount'], 2) }}</td>
                    <td>{{ ucfirst($payment['paid_by'] ?? 'N/A') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No payment history found.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="info">
                <th colspan="3" class="text-right">Total:</th>
                <th class="text-right">{{ number_format(collect($allPayments)->sum('amount'), 2) }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>
</div>
