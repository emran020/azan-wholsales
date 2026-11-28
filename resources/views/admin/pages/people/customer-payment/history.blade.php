<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="primary">
                <th>SL</th>
                <th>Payment Date</th>
                <th>Order Date</th>
                <th>Order ID</th>
                <th>Warehouse</th>
                <th>Amount</th>
                <th>Paid Method</th>
                <th>Note</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->date }}</td>
                    <td>{{ $payment->order?->order_date ?? 'N/A' }}</td>
                    <td>
                        @if ($payment->order)
                        @php
                        $extrastr = $payment->order->id;
                        if (strlen($payment->order->id) < 6) {
                        $extrastr = substr('000000', 0, floor(6 - strlen($payment->order->id)));
                        } else {
                        $extrastr = substr('0000000', 0, floor(7 - strlen($payment->order->id)));
                        } @endphp
                        ORD-{{ date('Ymd', strtotime($payment->order->order_date)) . '-' . $extrastr . $payment->order->id }}
                        @if ($payment->order->reseller_order_id)
                        Reseller Order Id:{{ $payment->order->reseller_order_id }}
                        @endif
                        @else
                        N/A
                        @endif
                </td>
                    <td>{{ $payment->order?->warehouse?->name ?? 'N/A' }}</td>
                    <td class="text-right">{{ number_format($payment->amount, 2) }}</td>
                    <td>
                        @if ($payment->paid_by == 'CC')
                            {{ 'Credit Card' }} <br>
                            <small>Card No: {{ $payment->pcc_no }}</small>
                        @elseif($payment->paid_by == 'Bkash' || $payment->paid_by == 'Nagad' || $payment->paid_by == 'Rocket')
                            {{ $payment->paid_by }} <br>
                            <small>({{ $payment->mobile_banking }})</small>
                        @elseif($payment->paid_by == 'Cheque')
                            {{ $payment->paid_by }} <br>
                            <small>({{ $payment->cheque_no }})</small>
                        @else
                            {{ ucfirst($payment->paid_by) }}
                        @endif
                    </td>
                    <td>{!! $payment->note !!}</td>
                    <td>
                        <div class="btn-group">
                            <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">
                                Actions <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu pull-right" role="menu">
                                  @can('customers-payment-edit')
                                    <li>
                                        <a href="#" onclick="editPayment({{ $payment->id }})" data-toggle="modal" data-target="#modalEditPayment">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                    </li>
                               @endcan
                                @can('customers-payment-delete')
                                    <li>
                                        <a href="#" onclick="if(confirm('Are you sure?')){ event.preventDefault(); document.getElementById('delete-hist-{{ $payment->id }}').submit(); }">
                                            <i class="fa fa-trash-o"></i> Delete
                                        </a>
                                        <form method="POST" id="delete-hist-{{ $payment->id }}" action="{{ route('admin.customers-payment.destroy', [$payment->id]) }}" style="display:none;">
                                            {{ csrf_field() }}
                                            <input type="hidden" name="_method" value="DELETE">
                                        </form>
                                    </li>
                                @endcan
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No payment history found for this period.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="info">
                <th colspan="4" class="text-right">Total:</th>
                <th class="text-right">{{ number_format($payments->sum('amount'), 2) }}</th>
                <th colspan="4"></th>
            </tr>
        </tfoot>
    </table>
</div>
