<h2 class="text-center"> Supplier Purchase Report 
    <small>
        @if($s_start_date && $s_end_date)
            (<b>{{ $s_start_date }}</b> - <b>{{ $s_end_date }}</b>)
        @else
            (All Time)
        @endif
    </small>
</h2>
{{-- supplier data --}}
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <td>{{ $data['supplier']->name }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ $data['supplier']->email }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ $data['supplier']->phone }}</td>
                                    </tr>
                                    <tr>
                                        <td>{{ $data['supplier']->address }}</td>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<table class="table table-bordered table-hover table-striped">
    <thead>
        <tr>
            <th style="width: 65px;">SL</th>
            <th style="width: 75px;">Date</th>
            <th style="width: 140px;">Purchase ID</th>
            <th style="width: 175px;">Biller</th>
            <th style="width: 170px;">Warehouse</th>
            <th style="width:80px;">Quantity</th>
            <th style="width: 80px;">Grand Total</th>
            <th style="width: 80px;">Paid</th>
            <th style="width: 80px;">Due</th>
            <th style="width: 80px;">Advance</th>
            <th style="width: 105px;">Payment Status</th>
        </tr>
    </thead>
    <tbody>
        @php
            $total_purchase_qty = 0;
            $total_purchase_amount = 0;
            $total_purchase_paid = 0;
            $total_purchase_due = 0;
            $total_purchase_advance = 0;
        @endphp
        @forelse ($data['purchase'] as $item)
            <tr>
                <td class="text-center">
                    {{ $loop->iteration }}</td>
                <td class="text-center">
                    {{ $item->purchase_date }}</td>
                <td class="text-center">
                    @php
                        $prsId = '';
                        if ($item->id) {
                            $extrastr = $item->id;
                            if (strlen($item->id) < 6) {
                                $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                            }
                            $prsId =
                                'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id;
                        }
                    @endphp
                    {{ $prsId }}
                </td>
                <td>
                    {{ $item->user ? $item->user->name : '' }}</td>
                <td>
                    {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                </td>
                <td class="text-right">
                    @php
                        $total_purchase_qty += $item->total_qty;
                    @endphp
                    {{ number_format($item->total_qty, 2) }}</td>
                <td class="text-right">
                    @php
                        $total_purchase_amount += $item->total_amount;
                    @endphp
                    {{ number_format($item->total_amount, 2) }}</td>
                <td class="text-right">
                    @php
                        $paid_amount = $item->supplier_payment->supplier_payment_amount ?? 0;
                        $total_purchase_paid += $paid_amount;
                    @endphp
                    {{ number_format($paid_amount, 2) }}</td>
                <td class="text-right">
                    @php
                        $due_amount = ($item->total_amount - $item->discount_amount) - $paid_amount;
                    @endphp
                    @if ($due_amount >= 0)
                        {{ number_format($due_amount, 2) }}
                        @php $total_purchase_due += $due_amount; @endphp
                    @else
                        0.00
                    @endif
                </td>
                <td class="text-right">
                    @if ($due_amount < 0)
                        {{ number_format(abs($due_amount), 2) }}
                        @php $total_purchase_advance += abs($due_amount); @endphp
                    @else
                        0.00
                    @endif
                </td>
                <td>
                    <div class="text-center">

                        @if ($item->payment_status == 1)
                            <span>{{ 'Paid' }}</span>
                        @elseif($item->payment_status == 2)
                            <span>{{ 'Partial' }}</span>
                        @else
                            <span>{{ 'Due' }}</span>
                        @endif

                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td>No Data Found</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5" class="text-right">Total :</th>
            <th class="text-right">{{ number_format($total_purchase_qty, 2) }}
            </th>
            <th class="text-right">
                {{ number_format($total_purchase_amount, 2) }}</th>
            <th class="text-right">
                {{ number_format($total_purchase_paid, 2) }}
            </th>
            <th class="text-right">{{ number_format($total_purchase_due, 2) }}
            </th>
            <th class="text-right">{{ number_format($total_purchase_advance, 2) }}
            </th>
        </tr>
    </tfoot>
</table>
