@extends('admin.layouts.master')
@section('title')
    View Sale Details
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">Invoice</li>
                <li>Details</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-file"></i>
                {{-- @if ($invoices)
                    @php
                        $extrastr = $invoices->id;
                        if (strlen($invoice->id) < 6) {
                            $extrastr = substr('000000', 0, floor(6 - strlen($invoice->id)));
                        }
                    @endphp
                    ORD-{{ date('Ymd', strtotime($invoices->order_date)) . '-' . $extrastr . $invoices->id }}
                @endif --}}

            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="" class="sledit">
                                    <i class="fa fa-edit"></i> Edit Sale </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-money"></i> View Payments </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-dollar"></i> Add Payment </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-envelope-o"></i> Send Email </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-file-pdf-o"></i> Export to PDF file </a>
                            </li>
                            <li>
                                <a href="" data-target="#myModal" data-toggle="modal">
                                    <i class="fa fa-truck"></i> Add Delivery </a>
                            </li>
                            <li>
                                <a href="">
                                    <i class="fa fa-angle-double-left"></i> Return Sale </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <div class="print-only col-xs-12">
                        <img src="" alt="Rasel Mahmud- ES">
                    </div>



                    <div class="well well-sm">


                        <div class="clearfix"></div>
                        <div class="clearfix"></div>




                        <div class="clearfix"></div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped print-table order-table">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Sales</th>
                                        <th>Warehouse</th>
                                        <th>Quantity</th>
                                        <th>Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $sale_ids = explode(',', $invoice->sale_ids);
                                        $i = 0;
                                        $total_amount = 0;
                                        $total_qty = 0;
                                    @endphp
                                    @foreach ($sale_ids as $order_id)
                                        @php
                                            $orders = App\Models\ProductOrder::find($order_id);
                                            if ($orders) {
                                                $total_amount += $orders->total_amount;
                                                $total_qty += $orders->total_qty;
                                            }
                                        @endphp
                                        @if ($orders)
                                            <tr>
                                                <td>{{ ++$i }}</td>
                                                <td>{{ $orders->id }}</td>
                                                <td>{{ $orders->warehouse->name ?? 'N/A' }}</td>
                                                <td>{{ $orders->total_qty }}</td>
                                                <td>{{ $orders->total_amount }}</td>
                                            </tr>
                                            <tr>
                                                <td colspan="5">
                                                    <table
                                                        class="table table-bordered table-hover table-striped print-table order-table">
                                                        <thead>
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
                                                                )->get(); // Fetch the product order items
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
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3"><strong>Total</strong></td>
                                        <td><strong>{{ $total_qty }}</strong></td>
                                        <td><strong>{{ number_format($total_amount, 2) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        {{-- <div class="row">
                            <div class="col-xs-4">
                                @if ($invoices->sale_note)
                                    <div class="well well-sm">
                                        <p><strong> Sale Note: </strong></p>
                                        <p>{!! $invoices->sale_note !!}</p>
                                    </div>
                                @endif
                            </div>
                            <div class="col-xs-4">
                                @if ($invoices->staff_note)
                                    <div class="well well-sm">
                                        <p><strong> Staff Note: </strong></p>
                                        <p>{!! $invoices->staff_note !!}</p>
                                    </div>
                                @endif
                            </div>

                            <div class="col-xs-4">
                                <div class="well well-sm">
                                    <p>Created by: {{ $invoices->user ? ucfirst($invoices->user->name) : '' }} </p>
                                    <br>
                                    <p>Date: {{ $invoices->created_at }}</p>
                                </div>
                            </div>
                        </div> --}}

                        <div id="payment_buttons" class="row text-center padding10 no-print">

                            <div class="col-xs-6 text-center">
                                {{-- <form action="" method="post">
                                <button type="submit" name="submit" class="btn btn-primary btn-lg btn-block"><i
                                        class="fa fa-money"></i> Pay by Paypal</button>
                            </form> --}}
                            </div>

                            <div class="col-xs-6 text-center">

                            </div>
                            <div class="clearfix"></div>
                        </div>
                    </div>

                </div>
                <div class="buttons">
                    <div class="btn-group btn-group-justified">
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                                title="" data-original-title="View Payments">
                                <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">View Payments</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                                title="" data-original-title="Add Payment">
                                <i class="fa fa-money"></i> <span class="hidden-sm hidden-xs">Add Payment</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                                title="" data-original-title="Email">
                                <i class="fa fa-envelope-o"></i> <span class="hidden-sm hidden-xs">Email</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            {{-- <a href="{{ route('admin.sales.generatePDF', $invoices->id) }}" class="tip btn btn-primary"
                                title="" data-original-title="Download as PDF">
                                <i class="fa fa-download"></i> <span class="hidden-sm hidden-xs">PDF</span>
                            </a> --}}
                        </div>
                        <div class="btn-group">
                            <a href="" data-toggle="modal" data-target="#myModal" class="tip btn btn-primary tip"
                                title="" data-original-title="Add Delivery">
                                <i class="fa fa-truck"></i> <span class="hidden-sm hidden-xs">Add Delivery</span>
                            </a>
                        </div>
                        <div class="btn-group">
                            {{-- <a href="{{ route('admin.sales.edit', $invoices->id) }}"
                                class="tip btn btn-warning tip sledit" title="" data-original-title="Edit">
                                <i class="fa fa-edit"></i> <span class="hidden-sm hidden-xs">Edit</span>
                            </a> --}}
                        </div>
                        {{-- <div class="btn-group">
                            <a href="#" class="tip btn btn-danger bpo" title=""
                                onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $invoices->id }}').submit(); }"
                                data-html="true" data-placement="top" data-original-title="<b>Delete Sale</b>">
                                <i class="fa fa-trash-o"></i>
                                <span class="hidden-sm hidden-xs">Delete</span>
                            </a>
                            <form method="POST" id="delete-form-{{ $invoices->id }}"
                                action="{{ route('admin.sales.destroy', [$invoices->id]) }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="_method" value="DELETE">
                            </form>
                        </div> --}}

                    </div>
                </div>
            </div>
        </div>
    @endsection
