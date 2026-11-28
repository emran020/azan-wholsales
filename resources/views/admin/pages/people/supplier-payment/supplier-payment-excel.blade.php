<table>
    <thead>
        <tr>
            <th style="width: 50px">SL</th>
            <th style="width: 200px">Supplier Name</th>
            <th style="width: 200px">Company</th>
            <th style="width: 250px">Contact</th>
            <th style="width: 120px">Total Payments</th>
            <th style="width: 150px">Total Amount</th>
        </tr>
    </thead>

    <tbody>
        @php
            $totalPayments = 0;
            $totalAmount = 0;
        @endphp

        @foreach ($data['suppliers_with_payments'] as $key => $supplier)
            @php
                $paymentCount = $supplier->supplier_payment->count();
                $amountSum = $supplier->supplier_payment->sum('amount');

                $totalPayments += $paymentCount;
                $totalAmount += $amountSum;
            @endphp

            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ ucfirst($supplier->name) }}</td>
                <td>{{ $supplier->company }}</td>
                <td>
                    @if($supplier->phone)
                        {{ $supplier->phone }}<br>
                    @endif
                    @if($supplier->email)
                        {{ $supplier->email }}
                    @endif
                </td>
                <td>{{ $paymentCount }}</td>
                <td>{{ number_format($amountSum, 2) }}</td>
            </tr>
        @endforeach
    </tbody>

    <tfoot>
        <tr>
            <th colspan="4">Total</th>
            <th>{{ $totalPayments }}</th>
            <th>{{ number_format($totalAmount, 2) }}</th>
        </tr>
    </tfoot>
</table>