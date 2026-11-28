<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center"> Customer Balance Report </h2>
        <table>
        <thead>
            <tr>
                <td>
                    <b>Customer Balance Report
                        @if($start_date && $end_date)
                            {{ $start_date }} - {{ $end_date }}
                        @else
                            {{ $start_date }}
                        @endif
                    </b>
                </td>
            </tr>
            <tr>
                <th>Name : </th>
                <td>{{ $customer->name }}</td>
            </tr>
            <tr>
                <th>Phone</th>
                <td>{{ $customer->phone }}</td>
            </tr>
            <tr>
                <th>Email</th>
                <td>{{ $customer->email }}</td>
            </tr>
            <tr>
                <th>Address</th>
                <td>{{ $customer->customer_address->address }}</td>
            </tr>
        </thead>
    </table>
    <table class="table">
        <thead>
            <tr>
                <th>SL</th>
                <th>Date</th>
                <th>Track ID</th>
                <th>Sales Amount</th>
                <th>Paid Amount</th>
                <th>Return</th>
                <th>Balance</th>
            </tr>
        </thead>
        @php
            $transactions = [];
            $sales_full_total_amount = 0;
            $sales_return_total_amount = 0;
            $payment_total_amount = 0;
            $b_w_id = request('balance_warehouse_id');

            // 1. Sales (which may have linked payments and returns)
            foreach ($data['sales'] as $item) {
                if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                if ($item->order_status != 0) {
                    $payment = $item->customer_payment ? $item->customer_payment->order_payment_amount : 0;
                    $return = $item->product_return ? $item->product_return->order_return_amount : 0;
                    $full_amount = $item->grand_total + $return;
                    
                    $sales_full_total_amount += $full_amount;
                    $sales_return_total_amount += $return;
                    $payment_total_amount += $payment;

                    $extrastr = $item->id;
                    if (strlen($item->id) < 7) {
                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                    }
                    $ordId = 'ORD-' . date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id;

                    $transactions[] = [
                        'date' => date('Y-m-d', strtotime($item->order_date)),
                        'id' => $item->id,
                        'warehouse_id'=>$item->warehouse_id,
                        'track_id' => $ordId,
                        'type' => 'Sale',
                        'total_amount' => $full_amount,
                        'payment' => $payment,
                        'return' => 0,
                        'obj' => $item,
                        'sort_date' => date('Y-m-d', strtotime($item->order_date)),
                        'sale_id' => $item->id,
                        'row_priority' => 1
                    ];

                    if ($return > 0) {
                        $return_id = $item->id;
                        $return_date = $item->order_date;
                        
                        $transactions[] = [
                            'date' => date('Y-m-d', strtotime($return_date)),
                            'id' => $return_id,
                            'sale_id' => $item->id,
                            'warehouse_id'=>$item->warehouse_id,
                            'sale_track_id' => $ordId,
                            'track_id' => 'RTN-' . date('Ymd', strtotime($return_date)) . '-' . sprintf('%06d', $return_id) . ' (Linked)',
                            'type' => 'Return',
                            'total_amount' => 0,
                            'payment' => 0,
                            'return' => $return,
                            'obj' => null,
                            'sort_date' => date('Y-m-d', strtotime($return_date)),
                            'row_priority' => 2
                        ];
                    }
                }
            }

            // 2. Returns without order id
            foreach ($data['return_without_order_id'] as $item) {
                if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                $sales_return_total_amount += $item->total_amount;

                $transactions[] = [
                    'date' => date('Y-m-d', strtotime($item->return_date)),
                    'id' => $item->id,
                    'warehouse_id'=>$item->warehouse_id,
                    'track_id' => 'ORDWOID-' . date('Ymd', strtotime($item->return_date)) . '-' . sprintf('%06d', $item->id),
                    'type' => 'Return <br><small>(Return without order)</small>',
                    'total_amount' => 0,
                    'payment' => 0,
                    'return' => $item->total_amount,
                    'obj' => $item,
                    'sort_date' => date('Y-m-d', strtotime($item->return_date)),
                    'sale_id' => null,
                    'row_priority' => 1
                ];
            }

            // 3. Payments without order id
            foreach ($data['payment_without_order_id'] as $item) {
                if ($b_w_id === 'wholesale' && !in_array($item->warehouse_id, [2, 3])) continue;
                if ($b_w_id && $b_w_id !== 'wholesale' && $item->warehouse_id != $b_w_id) continue;

                $date = $item->date ?? $item->created_at;
                $payment_total_amount += $item->amount;

                $transactions[] = [
                    'date' => date('Y-m-d', strtotime($date)),
                    'id' => $item->id,
                    'warehouse_id'=>$item->warehouse_id,
                    'track_id' => 'PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id),
                    'type' => 'Payment <br><small>(Payment without order)</small>',
                    'total_amount' => 0,
                    'payment' => $item->amount,
                    'return' => 0,
                    'obj' => $item,
                    'sort_date' => date('Y-m-d', strtotime($date)),
                    'sale_id' => null,
                    'row_priority' => 1
                ];
            }

            // 4. Wholesale bulk payments
            foreach ($data['wholesale_payments'] as $item) {
                if ($b_w_id && $b_w_id !== 'wholesale') continue;

                $date = $item->date ?? $item->created_at;
                $payment_total_amount += $item->amount;

                $transactions[] = [
                    'date' => date('Y-m-d', strtotime($date)),
                    'id' => $item->id,
                    'warehouse_id' => null,
                    'track_id' => $item->reference_no ?? ('WH-PYM-' . date('Ymd', strtotime($date)) . '-' . sprintf('%06d', $item->id)),
                    'type' => 'Wholesale Payment',
                    'total_amount' => 0,
                    'payment' => $item->amount,
                    'return' => 0,
                    'obj' => $item,
                    'sort_date' => date('Y-m-d', strtotime($date)),
                    'sale_id' => null,
                    'row_priority' => 1
                ];
            }

            // Sort transactions by date ascending, then by track_id ascending
            usort($transactions, function($a, $b) {
                $dateCmp = strtotime($a['sort_date']) <=> strtotime($b['sort_date']);
                if ($dateCmp !== 0) {
                    return $dateCmp;
                }

                $a_pid = $a['sale_id'] ?? -1;
                $b_pid = $b['sale_id'] ?? -1;

                if ($a_pid !== $b_pid) {
                    return $a_pid <=> $b_pid;
                }

                $priorityCmp = $a['row_priority'] <=> $b['row_priority'];
                if ($priorityCmp !== 0) {
                    return $priorityCmp;
                }

                return strcmp($a['track_id'], $b['track_id']);
            });

            // Prepend opening balance row if a start_date filter is active
            $openingBalance = $data['opening_balance'] ?? 0;
            if (request('start_date')) {
                array_unshift($transactions, [
                    'date' => '',
                    'id' => null,
                    'warehouse_id'=>null,
                    'track_id' => 'Opening Balance',
                    'type' => 'Opening Balance',
                    'total_amount' => 0,
                    'payment' => 0,
                    'return' => 0,
                    'obj' => null,
                    'sort_date' => '0000-00-00',
                    'sale_id' => null,
                    'row_priority' => 0
                ]);
            }
            $balance_amount = $openingBalance;
        @endphp
        <tbody>
            @foreach ($transactions as $index => $row)
                @php
                if($row['warehouse_id'] == 2 || $row['warehouse_id'] == 3){
                    $balance_amount += floor($row['total_amount']) - floor($row['return']);
                }else{
                    $balance_amount += floor($row['total_amount']) - floor($row['payment']) - floor($row['return']);
                }
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">{{ $row['date'] }}</td>
                    <td class="text-center">
                        @if ($row['type'] == 'Return' && isset($row['sale_id']))
                            {{ $row['track_id'] }}
                            <br>
                            <span style="font-size: 11px;">
                                ({{ $row['sale_track_id'] }})
                            </span>
                        @else
                            {{ $row['track_id'] }}
                            {!! strpos($row['type'], '<br>') !== false ? '<br>' . explode('<br>', $row['type'])[1] : '' !!}
                        @endif
                    </td>
                    <td class="text-right">
                        {{ $row['total_amount'] > 0 ? number_format(floor($row['total_amount'])) : '' }}
                    </td>
                    <td class="text-right">
                        @if($row['warehouse_id'] ==2 || $row['warehouse_id'] ==3)
                            
                        @else
                            {{ $row['payment'] > 0 ? number_format(floor($row['payment'])) : '' }}
                        @endif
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
            @endforeach
        </tbody>
        <tfoot>
            @php
                $footer_sales = collect($transactions)->sum('total_amount');
                $footer_payment = collect($transactions)->filter(fn($r) => !in_array($r['warehouse_id'] ?? null, [2, 3], true))->sum('payment');
                $footer_return = collect($transactions)->sum('return');
                $footer_balance = $balance_amount;
            @endphp
            <tr class="active">
                <th class="text-right" colspan="3">Grand Total :</th>
                <th class="text-right">
                    {{ number_format(floor($footer_sales)) }}
                </th>
                <th class="text-right">
                    {{ number_format(floor($footer_payment)) }}
                </th>
                <th class="text-right">
                    {{ number_format(floor($footer_return)) }}
                </th>
                <th class="text-right text-primary">
                    @if($footer_balance < 0)
                        {{ number_format(abs(floor($footer_balance))) }} <span class="label label-info">Advance</span>
                    @else
                        {{ number_format(floor($footer_balance)) }} @if($footer_balance > 0)<span class="label label-warning">Due</span>@endif
                    @endif
                </th>
            </tr>
        </tfoot>
    </table>
</div>
