<div class="table-responsive">
    <table class="table table-bordered table-striped">
        <thead>
            <tr class="primary">
                <th>SL</th>
                <th>Payment Date</th>
                <th>Purchase Date</th>
                <th>Invoice NO</th>
                <th>Amount</th>
                <th>Paid By</th>
                <th>Note</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $payment->date }}</td>
                    <td>
                        @if($payment->purchase)
                        {{ $payment->purchase->purchase_date }}
                        @else
                        {{ 'N/A' }}
                        @endif
                    </td>
                    <td>
                        @if($payment->purchase)
                        @php
                            $extrastr = $payment->purchase->id;
                            if (strlen($payment->purchase->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($payment->purchase->id)));
                            }
                        @endphp
                        PRS-{{ date('Ymd', strtotime($payment->purchase->purchase_date)) . '-' . $extrastr . $payment->purchase->id }}
                        @else
                        {{ 'N/A' }}
                        @endif
                    </td>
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
                        @if (!$payment->purchase_id || auth()->user()->can('supplier-payment-delete'))
                            <div class="btn-group">
                                <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">
                                    Actions <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu pull-right" role="menu">
                                    @if (!$payment->purchase_id)
                                        <li>
                                            <a href="#" onclick="editSupplier({{ $payment->id }})" data-toggle="modal" data-target="#modalEditSupplier">
                                                <i class="fa fa-edit"></i> Edit
                                            </a>
                                        </li>
                                    @endif
                                    @can('supplier-payment-delete')
                                        <li>
                                            <a href="#" onclick="if(confirm('Are you sure?')){ event.preventDefault(); document.getElementById('delete-hist-{{ $payment->id }}').submit(); }">
                                                <i class="fa fa-trash-o"></i> Delete
                                            </a>
                                            <form method="POST" id="delete-hist-{{ $payment->id }}" action="{{ route('admin.supplier-payment.destroy', [$payment->id]) }}" style="display:none;">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="_method" value="DELETE">
                                            </form>
                                        </li>
                                    @endcan
                                </ul>
                            </div>
                        @else
                            No Actions
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No payment history found for this period.</td>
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
