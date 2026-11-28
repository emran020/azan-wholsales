<link href="{{ public_path('admin/styles/pdf/table.css') }}" rel="stylesheet">

<div class="mr">
    <h2 class="text-center">Reseller Return Report</h2>
    <table style="width:100%; margin-bottom:10px; font-size:11px;">
        <tr>
            <td style="width:50%; vertical-align:top;">
                <strong style="color:#428BCA;">{{ $data['reseller']->name ?? 'N/A' }}</strong><br>
                @if($data['reseller']->resellerStores)
                    Store: {{ $data['reseller']->resellerStores->store_name ?? 'N/A' }}<br>
                @endif
                Phone: {{ $data['reseller']->phone ?? 'N/A' }} |
                Email: {{ $data['reseller']->email ?? 'N/A' }}
            </td>
            <td style="width:50%; text-align:right; vertical-align:top;">
                @if($data['start_date'] || $data['end_date'])
                    <strong>Period:</strong>
                    {{ $data['start_date'] ? date('d M, Y', strtotime($data['start_date'])) : 'Start' }}
                    -
                    {{ $data['end_date'] ? date('d M, Y', strtotime($data['end_date'])) : 'End' }}
                @else
                    <strong>Period:</strong> All Time
                @endif
            </td>
        </tr>
    </table>
<table class="table">
    <thead>
        <tr>
            <th>SL</th>
            <th>Date</th>
            <th>Order ID</th>
            <th>Warehouse</th>
            <th>Note</th>
            <th>Reason for cancellation</th>
            <th>Quantity</th>
            <th>Amount</th>
        </tr>
    </thead>
    @php
        $total_return_qty = 0;
        $total_return_amnt = 0;
    @endphp

    <tbody>
        @forelse ($data['return'] as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item->return_date }}</td>
                <td class="text-center">
                    @php
                        $ordId = $item->order
                            ? 'ORD-' . date('Ymd', strtotime($item->order->order_date)) . '-' . sprintf('%06d', $item->order->id)
                            : 'ORDWOID-' . date('Ymd', strtotime($item->return_date)) . '-' . sprintf('%06d', $item->id);
                    @endphp
                    {{ $ordId }}
                </td>
                <td class="text-center">{{ $item->warehouse?->name ? ucfirst($item->warehouse->name) : '' }}</td>
                <td>{!! $item->return_note !!}</td>
                <td>{!! $item->reson_for_cancellation !!}</td>
                <td class="text-right">
                    @php
                        $total_return_qty += $item->total_qty;
                    @endphp
                    <strong>{{ $item->total_qty }}</strong>
                </td>
                <td class="text-right">
                    @php
                        $total_return_amnt += $item->total_amount;
                    @endphp
                    <strong>{{ number_format($item->total_amount, 2) }}</strong>
                </td>
            </tr>
        @empty
            <tr>
                <td class="text-center" colspan="8">No Data Found</td>
            </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="6" class="text-right">Total :</th>
            <th class="text-right">{{ $total_return_qty }}</th>
            <th class="text-right">{{ number_format($total_return_amnt, 2) }}</th>
        </tr>
    </tfoot>
</table>
</div>
