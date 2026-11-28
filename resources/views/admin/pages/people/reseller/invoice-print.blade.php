<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Invoice Print </title>
</head>
<style>
    .invoice {
        border: 1px solid #ccc;
        padding: 20px;
        margin-top: 50px;
    }

    .head {
        background-color: #428BCA;
        color: white;
        text-align: center !important;
        border: 1px solid #141414;
        text-align: center;
    }

    .table {
        width: 100%;
        margin-bottom: 20px;
        border: 1px solid #141414;
        padding: 5px;
        margin: 5px;
    }

    .content {
        text-align: center;

    }


    @media print {
        .table th {
            background-color: #428BCA !important;
            -webkit-print-color-adjust: exact;
        }
    }

    .table th {
        text-align: center;
        border: 1px solid #141414;

    }

    .table td {
        text-align: center;
        padding: 5px;
        border: 1px solid #141414;
    }
</style>

<body>
@php
    $primaryAddress = $invoice->reseller->resellerStoreAddresses->where('type', 'primary')->first();
@endphp


    {{-- <div id="printableArea">
        <div class="col-md-4" style="text-align: left;">
			<img src="https://suadmin.saverspharma.com/storage/images//warehouse/w-3OxGtnzfpysLVQadZZZMWZFPWnZjeX.png" style="width:45px"/><br/>
			Azan Wholesale</br/>
			Address:H;262,R:19,Mohakhali DOSH, Dhaka 1206</br/>
			Phone:+8801823119955
            <h6>Date:{{ $invoice->date }} </h6>
			
        </div>
        <div class="col-md-4">
			
        </div>

        <div class="col-md-4" style="text-align: right;">
            Reseller Name: {{ strtoupper($invoice->reseller->name) }}<br>

           
            Store Name: {{ strtoupper($invoice->resellerStore->store_name) }}<br>
            Phone: {{ $invoice->resellerStore->store_phone }}<br>
            Address: {{ $primaryAddress->address ?? 'N/A' }}<br><br>

        </div>
        @php
            $sale_ids = $invoice->sale_ids = explode(',', $invoice->sale_ids);
            $i = 0;
        @endphp
        @foreach ($sale_ids as $orders_ids)
            <table class="table table-bordered ">
                <thead class="head">
                    <tr>
                        <th>Sl</th>
                        <th>Slaes</th>
                        <th>Warehouse</th>
                        <th>Quantity</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody class="content">
                    <tr>
                        @php
                            $orders = App\Models\ProductOrder::find($orders_ids);
                        @endphp
                        <td>{{ $i }}</td>
                        <td>{{ $orders->id }}</td>
                        <td>{{ $orders->warehouse->name }}</td>
                        <td>{{ $orders->total_qty }}</td>
                        <td>{{ $orders->total_amount }}</td>
                    </tr>
                    <tr>
                        <td colspan="5">
                            <table class="table table-bordered second-table" style="padding-right: 10px;">
                                <thead class="second-head">
                                    <tr>
                                        <th>Sl</th>
                                        <th>Product Name</th>
                                        <th>Sku</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $orderDetails = App\Models\ProductOrderItem::where(
                                            'product_order_id',
                                            $orders->id,
                                        )->get();
                                    @endphp
                                    @foreach ($orderDetails as $orderDetail)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $orderDetail->product_name }}</td>
                                            <td>{{ $orderDetail->product_sku }}</td>
                                            <td>{{ $orderDetail->price }}</td>
                                            <td>{{ $orderDetail->quantity }}</td>
                                            <td>{{ $orderDetail->total_amount }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </td>

                    </tr>

                </tbody>

            </table>
            @php
                $i++;
            @endphp
        @endforeach
    </div> --}}


    <div id="printableArea">
        <div class="row">
            <div class="col-md-4">
				<img src="{{ asset('admin/warehouses/azan-logo.png') }}" style="width:100px"/><br/>
				Phone:+8801823119955
                <h5>Date:{{ $invoice->created_at->format('d/m/Y') }} </h5>
            </div>
            <div class="col-md-4">

            </div>

            <div class="col-md-4" style="text-align: right !important;">
                Reseller Name: {{ $invoice->reseller->name }}<br>
                Store Name: {{ $invoice->resellerStore->store_name }}<br>
                Phone: {{ $invoice->resellerStore->store_phone }}<br>
                Address: {{ $primaryAddress->address ?? 'N/A' }}<br><br>

            </div>
        </div>
        <table class="table table-bordered ">
            <thead class="head">
                <tr>
                    <th class="text-center">Sl</th>
                    <th>Order Id</th>
                    <th>Product Name</th>
                    <th>Sku</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody class="content">
                @php
                    $total_amount = 0;
                    $total_qty = 0;
                @endphp
                @foreach ($orderDetails as $orderDetail_data)
                    @php
                        $total_amount += $orderDetail_data['total_amount'];
                        $total_qty += $orderDetail_data['quantity'];
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $orderDetail_data['product_order_id'] }}</td>
                        <td>{{ $orderDetail_data['product_name'] }}</td>
                        <td>{{ $orderDetail_data['product_sku'] }}</td>
                        <td>{{ $orderDetail_data['price'] }}</td>
                        <td>{{ $orderDetail_data['quantity'] }}</td>
                        <td>{{ $orderDetail_data['total_amount'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5"><strong>Total</strong></td>
                    <td><strong>{{ $total_qty }}</strong></td>
                    <td><strong>{{ number_format($total_amount, 2) }}</strong></td>
                </tr>
				<tr>
				<td colspan="4"></td>
				<td colspan="2"><strong>Delivery Amount:</strong></td>
				<td><strong>{{ number_format($invoice->delivery_amount,2) }}</strong></td>
			</tr>
			<tr>
				<td colspan="4"></td>
				<td colspan="2"><strong>Total:</strong></td>
				<td><strong>{{ number_format(($total_amount + $invoice->delivery_amount),2)}}</strong></td>
			</tr>
            </tfoot>
        </table>

    </div>

</body>

</html>
