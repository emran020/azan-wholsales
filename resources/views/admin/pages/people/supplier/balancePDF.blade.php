<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Supplier Balance Report 
        <small>
            @if($data['b_start_date'] && $data['b_end_date'])
                (<b>{{ $data['b_start_date'] }}</b> - <b>{{ $data['b_end_date'] }}</b>)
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
    <table class="table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Track ID</th>
            <th>Purchase Amount</th>
            <th>Paid Amount</th>
            <th>Return</th>
            <th>Balance</th>
        </tr>
    </thead>
    @php
        $transactions = [];
        $purchase_full_total_amount = 0;
        $purchase_return_total_amount = 0;
        $payment_total_amount = 0;

        // 1. Purchases (which may have linked payments and returns)
        foreach ($data['supplier_payment'] as $item) {
            $payment = $item->supplier_payment ? $item->supplier_payment->supplier_payment_amount : 0;
            $return = $item->purchase_return ? $item->purchase_return->purchase_return_amount : 0;
            $full_amount = $item->total_amount + $return - $item->discount_amount;
            
            $purchase_full_total_amount += $full_amount;
            $purchase_return_total_amount += $return;
            $payment_total_amount += $payment;

            $transactions[] = [
                'date' => $item->purchase_date,
                'id' => $item->id,
                'track_id' => 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . sprintf('%06d', $item->id),
                'type' => 'Purchase',
                'total_amount' => $full_amount,
                'payment' => $payment,
                'return' => 0,
                'obj' => $item,
                'sort_date' => $item->purchase_date,
                'purchase_id' => $item->id,
                'row_priority' => 1
            ];

            if ($return > 0) {
                $return_id = $item->purchase_return->id ?? $item->id;
                $return_date = $item->purchase_return->purchase_return_date ?? $item->purchase_date;
                
                $transactions[] = [
                    'date' => $return_date,
                    'id' => $return_id,
                    'purchase_id' => $item->id,
                    'purchase_track_id' => 'PRS-' . date('Ymd', strtotime($item->purchase_date)) . '-' . sprintf('%06d', $item->id),
                    'track_id' => 'RTN-' . date('Ymd', strtotime($return_date)) . '-' . sprintf('%06d', $return_id),
                    'type' => 'Return',
                    'total_amount' => 0,
                    'payment' => 0,
                    'return' => $return,
                    'obj' => $item->purchase_return,
                    'sort_date' => $return_date,
                    'row_priority' => 2
                ];
            }
        }

        // 2. Payments without purchase
        foreach ($data['payment_without_purchase_id'] as $item) {
            $date = $item->date ?? $item->created_at;
            $payment_total_amount += $item->amount;

            $transactions[] = [
                'date' => date('Y-m-d', strtotime($date)),
                'id' => $item->id,
                'track_id' => 'PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id),
                'type' => 'Payment (without purchase)',
                'total_amount' => 0,
                'payment' => $item->amount,
                'return' => 0,
                'obj' => $item,
                'sort_date' => date('Y-m-d', strtotime($date)),
                'purchase_id' => null,
                'row_priority' => 1
            ];
        }

        // 3. Returns without purchase
        foreach ($data['purchase_return_without_purchase_id'] as $item) {
            $purchase_return_total_amount += $item->total_amount;

            $transactions[] = [
                'date' => $item->purchase_return_date,
                'id' => $item->id,
                'track_id' => 'RTN-' . date('Ymd', strtotime($item->purchase_return_date)) . '-' . sprintf('%06d', $item->id),
                'type' => 'Return (without purchase)',
                'total_amount' => 0,
                'payment' => 0,
                'return' => $item->total_amount,
                'obj' => $item,
                'sort_date' => $item->purchase_return_date,
                'purchase_id' => null,
                'row_priority' => 1
            ];
        }

        // Sort transactions by date ascending, then by track_id ascending
        usort($transactions, function($a, $b) {
            $dateCmp = strtotime($a['date']) <=> strtotime($b['date']);
            if ($dateCmp === 0) {
                return strcmp($a['track_id'], $b['track_id']);
            }
            return $dateCmp;
        });

        $balance_amount = $data['previous_outstanding_balance'];
    @endphp
    <tbody>
        @if($data['b_start_date'] ?? false)
            <tr style="background-color: #d9edf7;">
                <td class="text-center">-</td>
                <td class="text-center">{{ $data['b_start_date'] }}</td>
                <td class="text-center"><strong>Opening Balance</strong></td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">-</td>
                <td class="text-right">
                    @if($balance_amount < 0)
                        <strong>{{ number_format(abs(floor($balance_amount))) }}</strong>
                    @else
                        <strong>{{ number_format(floor($balance_amount)) }}</strong>
                    @endif
                </td>
            </tr>
        @endif
        @forelse ($transactions as $index => $row)
            @php
                $balance_amount += floor($row['total_amount']) - floor($row['payment']) - floor($row['return']);
            @endphp
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">{{ $row['date'] }}</td>
                <td class="text-center">
                    @if ($row['type'] == 'Return' && isset($row['purchase_id']))
                        {{ $row['track_id'] }}
                        <br/>
                        ({{ $row['purchase_track_id'] }})
                    @else
                        {{ $row['track_id'] }}
                    @endif
                </td>
                <td class="text-right">
                    {{ $row['total_amount'] > 0 ? number_format(floor($row['total_amount'])) : '' }}
                </td>
                <td class="text-right">
                    {{ $row['payment'] > 0 ? number_format(floor($row['payment'])) : '' }}
                </td>
                <td class="text-right">
                    {{ $row['return'] > 0 ? number_format(floor($row['return'])) : '' }}
                </td>
                <td class="text-right">
                    @if($balance_amount < 0)
                        {{ number_format(abs(floor($balance_amount))) }} 
                    @else
                        {{ number_format(floor($balance_amount)) }}
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">No Data Found</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr class="active">
            <th class="text-right" colspan="3">Grand Total :</th>
            <th class="text-right">
                {{ number_format(floor($purchase_full_total_amount)) }}
            </th>
            <th class="text-right">
                {{ number_format(floor($payment_total_amount)) }}
            </th>
            <th class="text-right">
                {{ number_format(floor($purchase_return_total_amount)) }}
            </th>
            <th class="text-right text-primary">
                @if($balance_amount < 0)
                    {{ number_format(abs(floor($balance_amount))) }} <span class="text-info">Advance</span>
                @else
                    {{ number_format(floor($balance_amount)) }} @if($balance_amount > 0)<span class="label label-warning">Due</span>@endif
                @endif
            </th>
        </tr>
    </tfoot>
</table>
</div>
