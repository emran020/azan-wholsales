<table>
    <thead>
        <tr>
            <th>SL</th>
            <th>Customer Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Total Payments</th>
            <th>Total Amount</th>
        </tr>
    </thead>

    <tbody>

        @foreach ($data['customers_with_payments'] as $customer)

            <tr>

                <td>{{ $loop->iteration }}</td>

                <td>{{ ucfirst($customer->name) }}</td>

                <td>{{ $customer->phone }}</td>

                <td>{{ $customer->email }}</td>

                <td class="text-center">
                    {{ $customer->customer_payment->count() }}
                </td>

                <td class="text-right">
                    {{ number_format($customer->customer_payment->sum('amount'), 2) }}
                </td>

            </tr>

        @endforeach

    </tbody>

    <tfoot>

        <tr class="info">

            <th class="text-right" colspan="4">
                Total:
            </th>

            <th class="text-center">
                {{ $data['customers_with_payments']->sum(fn($c) => $c->customer_payment->count()) }}
            </th>

            <th class="text-right">
                {{ number_format($data['customers_with_payments']->sum(fn($c) => $c->customer_payment->sum('amount')), 2) }}
            </th>

        </tr>

    </tfoot>

</table>