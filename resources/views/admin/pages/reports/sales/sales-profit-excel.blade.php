<table>
    <thead>
        <tr>
            <th colspan="12" style="font-size: 15px; font-weight: bold; text-align: center; height: 30px;">Sales Profit Report</th>
        </tr>
        @if(!empty($filters))
            <tr>
                <th colspan="12" style="text-align: left; background-color: #f7f7f9; font-size: 10pt; font-weight: normal; padding: 6px;">
                    @php
                        $filterList = [];
                        foreach ($filters as $k => $v) {
                            $filterList[] = $k . ': ' . $v;
                        }
                    @endphp
                    Applied Filters: {{ implode('   |   ', $filterList) }}
                </th>
            </tr>
            <tr>
                <td colspan="12" style="height: 5px;"></td>
            </tr>
        @endif
        <tr>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">SL</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Order ID</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Date</th>
            <th style="font-weight: bold; background-color: #d9edf7;">Warehouse</th>
            <th style="font-weight: bold; background-color: #d9edf7;">Sold By</th>
            <th style="font-weight: bold; background-color: #d9edf7;">Sold To</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: center;">Order Status</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Quantity</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Shipping</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Total Cost</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Total Sale</th>
            <th style="font-weight: bold; background-color: #d9edf7; text-align: right;">Profit</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($data as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td style="text-align: center;">
                    @php
                        $extrastr = $item->id;
                        if (strlen($item->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                        } else {
                            $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                        }
                    @endphp
                    ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                </td>
                <td style="text-align: center;">{{ $item->order_date }}</td>
                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{{ $item->user ? ucfirst($item->user->name) : '' }}</td>
                <td>
                    @if ($item->reseller_id != null)
                        @php
                            $storeName = $item->resellerStore ? $item->resellerStore->store_name : null;
                            if (!$storeName) {
                                $rs = \App\Models\ResellerStore::where('reseller_id', $item->reseller_id)->first();
                                $storeName = $rs ? $rs->store_name : '';
                            }
                        @endphp
                        {{ $storeName }}
                    @else
                        {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                    @endif
                </td>
                <td style="text-align: center;">
                    @if ($item->order_status == 0)
                        Canceled
                    @elseif ($item->order_status == 1)
                        Pending
                    @elseif ($item->order_status == 2)
                        Confirm
                    @elseif ($item->order_status == 3)
                        Hold
                    @elseif ($item->order_status == 4)
                        Shipped
                    @elseif ($item->order_status == 5)
                        Delivered
                    @elseif ($item->order_status == 6)
                        Partial-Delivered
                    @else
                        {{ $item->order_status }}
                    @endif
                </td>
                <td style="text-align: right;">{{ (float) $item->total_qty }}</td>
                <td style="text-align: right;">{{ (float) $item->shipping_charge }}</td>
                <td style="text-align: right;">{{ (float) ($item->calculated_cost ?? 0) }}</td>
                <td style="text-align: right;">{{ (float) ($item->grand_total - $item->shipping_charge) }}</td>
                <td style="text-align: right;">{{ (float) ($item->calculated_profit ?? 0) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="12" style="text-align: center;">Sorry! No data found.</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7" style="text-align: right; font-weight: bold; background-color: #f5f5f5;">TOTAL</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) ($totals['quantity'] ?? 0) }}</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) ($totals['total_shipping_charge'] ?? 0) }}</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) ($totals['total_sale_cost'] ?? 0) }}</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) ($totals['grand_total'] ?? 0) }}</th>
            <th style="text-align: right; font-weight: bold; background-color: #f5f5f5;">{{ (float) ($totals['total_profit'] ?? 0) }}</th>
        </tr>
    </tfoot>
</table>
