@extends('admin.layouts.master')
@section('title')
    Sales List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">List Sales</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <style>
        .highlight-row td,
        tr.clicked-row td,
        tr.clicked-row th {
            background-color: #d9f7e9 !important;
        }

        .highlight-error-row td {
            background-color: #fee2e2 !important;
        }

        .adjustment-row:hover td {
            cursor: pointer;
            background-color: #f5f5f5 !important;
        }
    </style>
    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-heart">
                </i>Sales (All Warehouses)
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('sales-create')
                                <li>
                                    <a href="{{ route('admin.sales.create') }}">
                                        <i class="fa fa-plus-circle"></i> Add Sale </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file </a>
                            </li>
                            <li class="divider"></li>
                        </ul>
                    </li>

                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-building-o tip"
                                data-placement="left" title="" data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="{{ route('admin.sales.index') }}"><i class="fa fa-building-o"></i> All
                                    Warehouses</a></li>
                            <li class="divider"></li>
                            @foreach ($warehouses as $item)
                                <li><a href="{{ route('admin.sale.by_warehouse', $item->id) }}">
                                        <i class="fa fa-building"></i>{{ ucfirst($item->name) }}</a>
                                </li>
                            @endforeach

                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#" onclick="return false;">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Reseller List"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus"
                            style="height:250px;overflow-y: auto;padding: 0px 10px;" role="menu" aria-labelledby="dLabel">
                            <li>
                                <input type="text" id="resellerSearch" class="form-control" placeholder="Search Reseller..."
                                    style="margin: 10px; width: 90%;" onkeyup="filterResellers(event)" />
                            </li>
                            <li class="divider"></li>
                            <li><a href="{{ route('admin.sales.index') }}"><i class="fa fa-building-o"></i> All Reseller</a>
                            </li>
                            <li class="divider"></li>
                            <div id="resellerList">
                                @foreach ($resellerstore as $item)
                                    <li class="reseller-item">
                                        <a href="{{ route('admin.sale.by_reseller', $item->reseller_id) }}">
                                            <i class="fa fa-building"></i>{{ ucfirst($item->store_name) }}
                                        </a>
                                    </li>
                                @endforeach
                            </div>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-list-alt tip"
                                data-placement="left" title="" data-original-title="Sales"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="?shop=yes"><i class="fa fa-shopping-cart"></i> Shop Sales</a></li>
                            <li><a href="?shop=no"><i class="fa fa-heart"></i> Staff Sales</a></li>
                            <li class="active"><a href=""><i class="fa fa-list-alt"></i> All Sales</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>

        <div class="box-content">
            gi t<div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    <div class="">
                        <form id="filter-form" action="{{ route('admin.sales.index') }}" method="GET">

                            <table class="table">
                                <tr>
                                    <th style="width: 255px">
                                        <select class="form-control" name="per_page" onChange="getProductsByFilter()"
                                            id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ $per_page == '10' ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ $per_page == '25' ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ $per_page == '50' ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ $per_page == '100' ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th></th>
                                    <th style="width: 300px">
                                        <input type="text" name="keyword" value="" onclick="set_null();" id="keyword"
                                            class="form-control ui-autocomplete-input" placeholder="Search"
                                            autocomplete="on" style="display: block !important;">
                                    </th>
                                </tr>
                            </table>

                        </form>
                        <table id="example" class="table table-bordered table-hover table-striped dataTable">
                            <thead>
                                <tr>
                                    <th width="2%">SL</th>
                                    <th width="5%">Order Date</th>
                                    <th width="14%">Order ID</th>
                                    <th width="3%">Reference No</th>
                                    <th width="3%">Biller</th>
                                    <th width="13%">Customer</th>
                                    <th width="7%">Warehouse</th>
                                    <th width="3%">Auto Transfer</th>
                                    <th width="9%">Sale Status</th>
                                    <th width="3%">Quantity</th>
                                    <th width="7%">Grand Total</th>
                                    <th width="7%">Paid</th>
                                    <th width="7%">Due</th>
                                    <th width="5%">Payment Status</th>
                                    <th width="7%">Traffic Source</th>
                                    <th width="5%" style="text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="tbody">
                                @foreach ($orders as $item)
                                    <tr class="sales-row {{ request()->updated_id == $item->id ? (session('error') || $errors->any() ? 'highlight-row highlight-error-row' : 'highlight-row') : '' }}">
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $date = \Carbon\Carbon::parse($item->order_date);
                                            @endphp
                                            {{ $date->format('Y-m-d') }}
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                } else {
                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                            } @endphp
                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                            @if (isset($locks[$item->id]) && $locks[$item->id]->user_id !== auth()->id())
                                                <i class="fa fa-lock text-danger"
                                                    title="Locked by {{ $locks[$item->id]->user_name }}"></i>
                                            @endif
                                            @if ($item->reseller_order_id)
                                                Reseller Order Id:{{ $item->reseller_order_id }}
                                            @endif
                                        </td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->reference_no }}</td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->user ? $item->user->name : '' }}</td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">
                                            @if($item->store_address_id)
                                                {{ ucfirst($item->resellerStore->store_name ?? '') }} <br>
                                                {{ ucfirst($item->resellerStore->store_phone ?? '') }} <br>
                                                {{ ucfirst($item->resellerStoreAddress->address ?? '') }} <br>
                                                {{ $item->resellerStoreAddress->area->name ?? '' }},
                                                {{ $item->resellerStoreAddress->district->district_name ?? '' }}
                                            @else
                                                {{ $item->name }} <br>
                                                {{ $item->phone }} <br>
                                                @if ($item->email)
                                                    {{ $item->email }},<br>
                                                @endif
                                                <p>
                                                    @if ($item->address)
                                                        {{ $item->address }},
                                                    @endif
                                                    @if ($item->area)
                                                        {{ $item->area->name }},
                                                    @endif
                                                    @if ($item->district)
                                                        {{ $item->district->district_name }}
                                                    @endif
                                            @endif

                                            </p>
                                        </td>

                                        @if ($item->web_id == 1)
                                            <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                                data-target="#modalDetails">
                                                SaversPharma
                                            </td>
                                        @elseif($item->web_id == 2)
                                            <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                                data-target="#modalDetails">
                                                EurasiaSupplies
                                            </td>
                                        @elseif($item->web_id == 3)
                                            <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                                data-target="#modalDetails">
                                                Azan Wholesale (API)
                                            </td>
                                        @else
                                            @if ($item->reseller_id != null)
                                                @php
                                                    $resellerstore = App\Models\ResellerStore::where(
                                                        'reseller_id',
                                                        $item->reseller_id,
                                                    )->first();

                                                @endphp
                                                <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                                    data-target="#modalDetails">
                                                    {{ $resellerstore->store_name ?? null }}
                                                    @if ($item->delivary_method == 1)
                                                        <br>
                                                        <span class="label label-customer">
                                                            <b>{{ 'Customer' }}</b>
                                                        </span>
                                                    @else
                                                        <br>
                                                        <span class="label label-reseller">
                                                            <b>{{ 'Reseller' }}</b>
                                                        </span>
                                                    @endif
                                                </td>
                                            @else
                                                <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                                    data-target="#modalDetails">
                                                    {{ ucfirst($item->warehouse ? $item->warehouse->name : '') }}
                                                </td>
                                            @endif
                                        @endif
                                        <td class="text-center">{{ $item->online_transfer == 1 ? 'Auto Transfer' : 'N/A' }}</td>
                                        <td class="text-center">
                                            <div class="text-center">
                                                <form action="{{ route('admin.change.order_status') }}" id="changeOrderStatus"
                                                    method="GET">
                                                    @csrf
                                                    <select @disabled($item->online_transfer == 1 && $item->transfer_status != 'completed') name="order_status" id="order_status_{{ $item->id }}"
                                                        onchange="changeOrderStatus({{ $item->id }})" class="form-control">
                                                        @if ($item->order_status == 6)
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 5)
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                        @elseif($item->order_status == 4)
                                                            <option class="text-info" value="4" selected>Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 3)
                                                            <option class="text-success" value="2">Confirm
                                                            </option>
                                                            <option class="text-warning" value="3" selected>Hold
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 2)
                                                            <option class="text-success" value="2" selected>Confirm
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                        @elseif($item->order_status == 1)
                                                            <option class="text-info" value="1" selected>Pending
                                                            </option>
                                                            <option class="text-success" value="2">Confirm
                                                            </option>
                                                            <option class="text-warning" value="3">Hold
                                                            </option>
                                                            <option class="text-info" value="4">Shipped
                                                            </option>
                                                            <option class="text-success" value="5">Delivered
                                                            </option>
                                                            <option class="text-warning" value="6">Partial-Delivered
                                                            </option>
                                                            <option class="text-danger" value="0">Canceled</option>
                                                        @else
                                                            <option class="text-danger" value="0">Canceled</option>
                                                        @endif

                                                    </select>
                                                </form>
                                                @if ($item->order_status == 0)
                                                    <span class="label label-danger">{{ 'Canceled' }}</span>
                                                @elseif ($item->order_status == 1)
                                                    <span class="label label-info">
                                                        @if ($item->print_status == 1)
                                                            <b style="color:red">{{ 'Pending' }}</b>
                                                        @else
                                                            {{ 'Pending' }}
                                                        @endif
                                                    </span>
                                                @elseif ($item->order_status == 2)
                                                    <span class="label label-info">{{ 'Confirm' }}</span>
                                                @elseif ($item->order_status == 3)
                                                    <span class="label label-info">{{ 'Hold' }}</span>
                                                @elseif ($item->order_status == 4)
                                                    <span class="label label-info">{{ 'Shipped' }}</span>
                                                @elseif ($item->order_status == 5)
                                                    <span class="label label-success">{{ 'Delivered' }}</span>
                                                @elseif ($item->order_status == 6)
                                                    <span class="label label-warning">{{ 'Partial-Delivered' }}</span>
                                                @endif

                                            </div>
                                        </td>

                                        <td class="text-center" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->total_qty }}
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="text-right">{{ $item->grand_total }}</div>
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->paid }}
                                        </td>
                                        <td class="text-right" onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->due }}</td>
                                        <td onClick="saleDetails({{ $item->id }}, this)" data-toggle="modal"
                                            data-target="#modalDetails">

                                            <div class="text-center">

                                                @if ($item->payment_status == 2 && $item->due != 0)
                                                    <span class="payment_status label label-warning">{{ 'Partial' }}</span>
                                                @elseif($item->payment_status == 0)
                                                    <span class="payment_status label label-danger">{{ 'Due' }}</span>
                                                @elseif($item->payment_status == 1 || $item->due == 0)
                                                    <span class="payment_status label label-success">{{ 'Paid' }}</span>
                                                @endif

                                            </div>
                                        </td>
                                        <td>{{ $item->trafic_source }}
                                            @if ($item->redx_status == 1)
                                                <br>
                                                <span class="label label-danger">
                                                    <b>Courier: Redx</b>
                                                </span>
                                            @endif

                                            @if ($item->paperfly_status == 1)
                                                <br>
                                                <span class="label label-success">
                                                    <b>Courier: Paperfly</b>
                                                </span>
                                            @endif

                                        </td>
                                        <td>
                                            <div class="text-center">
                                                <div class="btn-group text-left">
                                                    <button type="button"
                                                        class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                        data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                    <ul class="dropdown-menu pull-right" role="menu">
                                                        <li>
                                                            <a href="{{ route('admin.sales.view', $item->id) }}"><i
                                                                    class="fa fa-file-text-o"></i> Sale Details</a>
                                                        </li>
                                                        @if (
                                                                $item->order_status == 0
                                                                || $item->order_status == 4
                                                                || ($item->order_status == 5 && $item->edit_enable != 1)
                                                                || ($item->order_status == 6 && $item->edit_enable != 1)
                                                                || ($item->payment_status == 1 && $item->edit_enable != 1)
                                                            )
                                                        @else
                                                            @can('sales-edit')
                                                                @if(($item->online_transfer == 1 && $item->transfer_status == 'completed') || ($item->online_transfer == 0 && $item->transfer_status != 'completed'))
                                                                    <li><a href="{{ route('admin.sales.edit', [$item->id, 'page' => request()->page, 'keyword' => request()->keyword, 'per_page_filter' => request()->per_page, 'shop_filter' => request()->shop, 'warehouse_id_filter' => request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null, 'reseller_id_filter' => request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null]) }}"
                                                                            class="sledit"> <i class="fa fa-edit"></i>Edit
                                                                            Sale</a>
                                                                    </li>
                                                                @endif
                                                            @endcan
                                                            <li><a href="#" onClick="addressEdit({{ $item->id }})"
                                                                    data-toggle="modal" data-target="#modaladdressform"
                                                                    class="sledit"> <i class="fa fa-edit"></i>Edit
                                                                    Order Address</a>
                                                            </li>
                                                        @endif
                                                        {{-- <li>
                                                            <a href=""><i class="fa fa-plus-circle"></i> Duplicate
                                                                Sale</a>
                                                        </li> --}}
                                                        @if($item->reseller_id != null && $item->reseller_store_id != null && $item->customer_payment_status == 1 && $item->payment_status != 1)
                                                            @can('reselller-payment-permission')
                                                                <li>
                                                                    <a
                                                                        href="{{ route('admin.sales.toggleResellerPaymentPermission', $item->id) }}">
                                                                        <i class="fa fa-exchange"></i>
                                                                        {{ $item->reselller_payment_permission ? 'Disable' : 'Enable' }}
                                                                        Reseller Payment
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                        @endif
                                                        @if($item->reseller_id != null || $item->reseller_store_id != null)
                                                        @can('extra-delivery-charge')
                                                        <li><a href="javascript:void(0)" onClick="addExtraDeliveryCharge({{ $item->id }})"
                                                                data-toggle="modal" data-target="#extraDeliveryChargeModal"><i
                                                                    class="fa fa-truck"></i> Add Extra Delivery Charge</a></li>
                                                          @endcan
                                                        @endif
                                                        <li><a href="" onClick="paymentDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#payment"><i
                                                                    class="fa fa-money"></i> View Payments</a></li>
                                                        @if ($item->payment_status == 1 || $item->order_status == 0 || in_array($item->warehouse_id, [2, 3]))
                                                        @elseif($item->reseller_id != null && $item->reseller_store_id != null && $item->customer_payment_status == 1 && $item->reselller_payment_permission == 0)
                                                        @else
                                                            <li><a href="" data-toggle="modal" data-target="#addPaymentForm"
                                                                    onClick="addPayment({{ $item->id }})"><i
                                                                        class="fa fa-money"></i> Add Payment</a>
                                                            </li>
                                                        @endif
                                                        @canany(['customer-refunds-create', 'returns-create'])
                                                            @if ($item->isPaid() && $item->hasReturns() && $item->delivary_method == 0)
                                                                <li>
                                                                    <a href="javascript:void(0)" onclick="openIssueRefundModal({{ $item->id }})">
                                                                        <i class="fa fa-undo"></i> Issue Refund
                                                                    </a>
                                                                </li>
                                                            @endif
                                                        @endcanany
                                                        {{-- <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-archive"></i>
                                                                Packing List</a></li>
                                                        <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-truck"></i> Add
                                                                Delivery</a></li> --}}
                                                        @if ((($item->delivary_method == 1 && $item->reseller_id != '') || $item->reseller_id == '') && $item->paperfly_tracking_id == null && $item->redx_tracking_id == null)
                                                            <li>
                                                                <a href="#" data-toggle="modal" data-target="#courierModal"
                                                                    onclick="setCourierLinks('{{ route('admin.sales.sendParcel', $item->id) }}', '{{ route('admin.sales.sendPaperfly', $item->id) }}')">
                                                                    <i class="fa fa-truck"></i> Send to Courier
                                                                </a>
                                                            </li>
                                                        @endif
                                                        <li><a href="{{ route('admin.sales.generatePDF', $item->id) }}"><i
                                                                    class="fa fa-file-pdf-o"></i> Download as PDF</a>
                                                        </li>

                                                        @if ($item->reseller_id != '')
                                                            <li><a href="{{ route('admin.sales.printResellerInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Reseller
                                                                    Invoice</a>
                                                            </li>
                                                            @if ($item->delivary_method == 1)
                                                                <li><a href="{{ route('admin.sales.printCustomerInvoice', $item->id) }}"
                                                                        target="_blank"><i class="fa fa-print"></i> Customer
                                                                        Invoice</a>
                                                                </li>
                                                            @endif
                                                            @if ($item->reseller_id == 1)
                                                                <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                        target="_blank"><i class="fa fa-print"></i> Print
                                                                        invoice</a>
                                                                </li>
                                                            @endif
                                                        @else
                                                            <li><a href="{{ route('admin.sales.printInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Print
                                                                    invoice</a>
                                                            </li>
                                                            <li><a href="{{ route('admin.sales.printStoreInvoice', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-print"></i> Print
                                                                    Store
                                                                    invoice</a>
                                                            </li>
                                                        @endif
                                                        @if ($item->reseller_id != null)
                                                            <li><a href="{{ route('admin.sales.reseller.invoice.excel', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-file-excel-o"></i>
                                                                    Invoice Excel</a>
                                                            </li>
                                                        @else
                                                            <li><a href="{{ route('admin.sales.customer.invoice.excel', $item->id) }}"
                                                                    target="_blank"><i class="fa fa-file-excel-o"></i>
                                                                    Invoice Excel</a>
                                                            </li>
                                                        @endif
                                                        <li><a href="" data-toggle="modal" data-target="#myModal"><i
                                                                    class="fa fa-envelope"></i>
                                                                Email Sale </a>
                                                        </li>
                                                        @can('return-enable')
                                                            @if (($item->order_status == 5 || $item->payment_status == 1) && !((int) $item->delivary_method === 1 && (int) $item->payment_status === 1))
                                                                <li>
                                                                    <a href="#"
                                                                        onclick="event.preventDefault(); this.nextElementSibling.submit();">
                                                                        <i class="fa fa-undo"></i>
                                                                        {{ $item->edit_status == 0 ? 'Return Enable' : 'Return Disable' }}
                                                                    </a>

                                                                    <form
                                                                        action="{{ route('admin.sales.return.enable', [$item->id, 'page' => request()->page, 'keyword' => request()->keyword, 'per_page_filter' => request()->per_page, 'shop_filter' => request()->shop, 'warehouse_id_filter' => request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null, 'reseller_id_filter' => request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null]) }}"
                                                                        method="POST" style="display:none;">
                                                                        @method('PUT')
                                                                        @csrf
                                                                    </form>
                                                                </li>
                                                            @endif
                                                        @endcan

                                                        @can('enable-sale-edit')
                                                            @if ($item->payment_status == 1)
                                                                <li>
                                                                    <a href="#"
                                                                        onclick="event.preventDefault(); this.nextElementSibling.submit();">
                                                                        <i class="fa fa-edit"></i>
                                                                        {{ $item->edit_enable == 0 ? 'Edit Enable' : 'Edit Disable' }}
                                                                    </a>

                                                                    <form
                                                                        action="{{ route('admin.sales.edit.enable', [$item->id, 'page' => request()->page, 'keyword' => request()->keyword, 'per_page_filter' => request()->per_page, 'shop_filter' => request()->shop, 'warehouse_id_filter' => request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null, 'reseller_id_filter' => request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null]) }}"
                                                                        method="POST" style="display:none;">
                                                                        @method('PUT')
                                                                        @csrf
                                                                    </form>
                                                                </li>
                                                            @endif
                                                        @endcan

                                                        @if (
                                                                $item->order_status == 0 ||
                                                                $item->payment_status == 1 ||
                                                                $item->payment_status == 2 ||
                                                                $item->order_status == 4 ||
                                                                $item->order_status == 5 ||
                                                                $item->order_status == 6
                                                            )
                                                        @else
                                                            @can('sales-delete')
                                                                <li>
                                                                    <a class="" href="#"
                                                                        onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $item->id }}').submit();}">
                                                                        <i class="fa fa-trash-o"></i> @php $item->order_status  @endphp
                                                                        Delete
                                                                        Sales
                                                                    </a>
                                                                    <form method="POST" id="delete-form-{{ $item->id }}"
                                                                        action="{{ route('admin.sales.destroy', $item->id) }}">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                    </form>
                                                                </li>
                                                            @endcan
                                                        @endif
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $orders->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Start Insert Modal --}}

    <div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Add Payment --}}
                <form action="{{ route('admin.sales.payment') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="page" id="page">
                    <input type="hidden" name="search_keyword" id="search_keyword">
                    <input type="hidden" name="per_page_filter" id="per_page_filter">
                    <input type="hidden" name="shop_filter" id="shop_filter">
                    <input type="hidden" name="warehouse_id_filter" id="warehouse_id_filter">
                    <input type="hidden" name="reseller_id_filter" id="reseller_id_filter">
                    <input type="hidden" name="warehouse_id" id="warehouse_id">
                    <div class="modal-body">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group has-feedback">
                                    <label for="date">Date *</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}" class="form-control"
                                        id="date">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control" id="reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div id="payments">

                            <div class="well well-sm well_1">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="payment">
                                                <div class="form-group has-feedback">
                                                    <label for="amount">Amount *</label>
                                                    <input name="amount" type="number" id="amount" value=""
                                                        class="form-control" onClick="amount_null()" onkeyup="maxValue()">
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount" value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount" value="">
                                                    <input type="hidden" id="total_amount" name="total_amount" value="">
                                                    <input type="hidden" id="customerId" name="customer_id" value="">
                                                    <input type="hidden" id="sId" name="sales_id" value="">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group has-feedback">
                                                <label for="paid_by">Paying by *</label>
                                                <select name="paid_by" id="paid_by" class="form-control"
                                                    onchange="payingBy()">
                                                    <option value="cash">Cash</option>
                                                    <option value="Bkash">Bkash</option>
                                                    <option value="Nagad">Nagad</option>
                                                    <option value="Rocket">Rocket</option>
                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                    <option value="gift_card">Gift Card</option>
                                                    <option value="CC">Credit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <span id="credit_card"></span>

                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <span class="file-input file-input-new">
                                <div class="input-group ">
                                    <div class="input-group-btn">
                                        <input id="attachment" type="file" data-browse-label="Browse ..." name="userfile"
                                            data-show-upload="false" data-show-preview="false" class="form-control file">
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="">
                                <textarea name="note" cols="40" rows="10" class="form-control" id="note"
                                    dir="ltr"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary"
                            onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Payment Details --}}
    <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Payment Details</h4>
                </div>
                <div class="modal-body">

                    <span id="payment_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function () {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Payment Details --}}

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modaladdressform" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="addressdetails_content"></span>

            </div>
        </div>
    </div>

    {{-- Start Extra Delivery Charge Modal --}}

    <div class="modal fade" id="extraDeliveryChargeModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Extra Delivery Charge </h4>
                </div>
                <div class="modal-body">

                    <span id="extra_delivery_charge_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function () {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>


    {{---- End Extra Delivery Charge Modal --}}
    @canany(['customer-refunds-create', 'returns-create'])
        @include('admin.pages.sales.refund.partials._refund_modal')
    @endcanany
@endsection


@push('scripts')
    <script>
        // Prevent dropdown from closing when interacting with the search box
        document.getElementById('resellerSearch').addEventListener('click', function (event) {
            event.stopPropagation();
        });

        // Filter function for searching resellers
        function filterResellers(event) {
            const searchInput = event.target.value.toLowerCase();
            const resellerItems = document.querySelectorAll('.reseller-item');

            resellerItems.forEach(item => {
                const text = item.textContent.toLowerCase();
                if (text.includes(searchInput)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        }

        function getProductsByFilter() {
            setTimeout(() => {
                $('#filter-form').submit();
            }, 2000);
        }

        function saleDetails(saletId, element) {
            // console.log(saletId);
            let page = '{{ request()->page ?? 1 }}';
            let keyword = '{{ request()->keyword ?? '' }}';
            let per_page_filter = '{{ request()->per_page ?? '' }}';
            let shop_filter = '{{ request()->shop ?? '' }}';
            let warehouse_id_filter = '{{ request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null }}';
            let reseller_id_filter = '{{ request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null }}';

            if (element) {
                $(element).closest('tr').addClass('clicked-row').siblings().removeClass('clicked-row');
            }

            $.ajax({
                url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                type: 'GET',
                data: {
                    id: saletId,
                    page: page,
                    keyword: keyword,
                    per_page: per_page_filter,
                    shop_filter: shop_filter,
                    warehouse_id_filter: warehouse_id_filter,
                    reseller_id_filter: reseller_id_filter
                },

            })

                .done(function (data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function addressEdit(saletId) {
            // console.log(saletId);
            let page = '{{ request()->page ?? 1 }}';
            let keyword = '{{ request()->keyword ?? '' }}';
            let per_page_filter = '{{ request()->per_page ?? '' }}';
            let shop_filter = '{{ request()->shop ?? '' }}';
            let warehouse_id_filter = '{{ request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null }}';
            let reseller_id_filter = '{{ request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null }}';
            $.ajax({
                url: '{{ URL::route('admin.sales.orderaddressmodal', 'saletId') }}',
                type: 'GET',
                data: {
                    id: saletId,
                    page: page,
                    keyword: keyword,
                    per_page_filter: per_page_filter,
                    shop_filter: shop_filter,
                    warehouse_id_filter: warehouse_id_filter,
                    reseller_id_filter: reseller_id_filter
                },

            })

                .done(function (data) {

                    $("#addressdetails_content").html(data.html);

                    window.show = function () {
                        var same = document.getElementById('same');
                        var billingAddress = document.getElementById('billing-address');
                        if (!same.checked) {
                            billingAddress.style.display = 'block';
                        } else {
                            billingAddress.style.display = 'none';
                        }
                    };

                    function loadOrderAreaModal(districtId, targetWrap, selectedAreaId, selectName) {
                        if (!districtId) {
                            $(targetWrap).html('<select class="form-control" name="' + selectName + '" style="width:100%"><option value="">Select Area</option></select>');
                            $(targetWrap).find('select').select2({ width: '100%' });
                            return;
                        }
                        $.ajax({
                            type: "get",
                            url: "{{ route('admin.people.getArea') }}",
                            data: { district_id: districtId },
                            dataType: "json",
                            success: function (response) {
                                var ht = '<select class="form-control" name="' + selectName + '" style="width:100%"><option value="">Select Area</option>';
                                $.each(response.area, function (key, value) {
                                    var selected = (selectedAreaId && value.id == selectedAreaId) ? 'selected' : '';
                                    ht += '<option value="' + value.id + '" ' + selected + '>' + value.name + '</option>';
                                });
                                ht += '</select>';
                                $(targetWrap).html(ht);
                                $(targetWrap).find('select').select2({ width: '100%' });
                            }
                        });
                    }

                    $('#addressdetails_content .shipping-district').select2({ width: '100%' });
                    $('#addressdetails_content .billing-district').select2({ width: '100%' });
                    $('#addressdetails_content #shipping_area_id').select2({ width: '100%' });
                    $('#addressdetails_content #billing_area_id').select2({ width: '100%' });

                    $('#addressdetails_content .shipping-district').on('change', function () {
                        loadOrderAreaModal($(this).val(), '#addressdetails_content #shipping_area_wrap', null, 'area_id');
                    });

                    $('#addressdetails_content .billing-district').on('change', function () {
                        loadOrderAreaModal($(this).val(), '#addressdetails_content #billing_area_wrap', null, 'billing_area_id');
                    });

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function addPayment(paymentId) {
            // console.log(paymentId);
            let paid_by = document.getElementById('paid_by').value;
            let page = '{{ request()->page ?? 1 }}';
            let keyword = '{{ request()->keyword ?? '' }}';
            let per_page_filter = '{{ request()->per_page ?? '' }}';
            let shop_filter = '{{ request()->shop ?? '' }}';
            let warehouse_id_filter = '{{ request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null }}';
            let reseller_id_filter = '{{ request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null }}';
            $.ajax({
                url: '{{ URL::route('admin.sales.get', 'paymentId') }}',
                type: 'GET',
                data: {
                    id: paymentId,
                    page: page,
                    keyword: keyword,
                    per_page_filter: per_page_filter,
                    shop_filter: shop_filter,
                    warehouse_id_filter: warehouse_id_filter,
                    reseller_id_filter: reseller_id_filter
                },

            })

                .done(function (data) {
                    let due = data.result.due;
                    let customerDue = parseFloat(data.result.customer_due);
                    if (data.result.reseller_payment_status == 0 && data.result.customer_payment_status == 2 && !isNaN(customerDue) && parseFloat(data.result.due) > customerDue) {
                        due = data.result.customer_due;
                    }

                    $("#amount").val(due);
                    $("#amount").attr("max", due); // Set the max value here
                    $("#old_due_amount").val(due);
                    $("#paid_amount").val(data.result.paid);
                    $("#total_amount").val(data.result.grand_total);
                    $("#customerId").val(data.result.customer_id);
                    $("#sId").val(data.result.id);
                    $("#page").val(data.page);
                    $("#search_keyword").val(data.keyword);
                    $("#per_page_filter").val(data.per_page_filter);
                    $("#shop_filter").val(data.shop_filter);
                    $("#warehouse_id_filter").val(data.warehouse_id_filter);
                    $("#reseller_id_filter").val(data.reseller_id_filter);
                    $("#warehouse_id").val(data.result.warehouse_id);
                    console.log(data);
                    maxValue(due);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        function getorderArea() {
            var district_id = $('#orderdistrict_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function (response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function (key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        //console.log(value);
                    });
                    ht += `</select>`;
                    $('#orderar').html('');
                    $('#orderarea').html(ht);

                }
            });
        }

        function payingBy() {
            var paid_by = document.getElementById('paid_by').value;
            // alert(paid_by);
            var ht = '';
            if (paid_by == 'CC') {
                ht = `<div class="row">
                                                                                                                                                                                                                                                                                                            <div class="col-md-6">
                                                                                                                                                                                                                                                                                                                <div class="form-group">
                                                                                                                                                                                                                                                                                                                    <input name="pcc_no" type="number" id="pcc_no_1" class="form-control" placeholder="Credit Card No" required>
                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                            <div class="col-md-6">
                                                                                                                                                                                                                                                                                                                <div class="form-group">

                                                                                                                                                                                                                                                                                                                    <input name="pcc_holder" type="text" id="pcc_holder_1" class="form-control" placeholder="Holder Name" required>
                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                            <div class="col-md-6">
                                                                                                                                                                                                                                                                                                                <div class="form-group">

                                                                                                                                                                                                                                                                                                                    <input name="phone" type="number" id="phone" class="form-control" placeholder="Phone Number" required>
                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                        </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Cheque') {
                ht = `<div class="form-group"><label for="cheque_no_1">Cheque No</label>
                                                                                                                                                                                                                                                                                                <input name="cheque_no" type="number" id="cheque_no" class="form-control cheque_no" required placeholder="Enter Cheque Number">
                                                                                                                                                                                                                                                                                                            </div>`;
                $("#credit_card").html(ht);
            } else if (paid_by == 'Bkash' || paid_by == 'Nagad' || paid_by == 'Rocket') {
                ht = `<div class="form-group"><label for="mobile_banking">Transaction No</label>
                                                                                                                                                                                                                                                                                                <input name="mobile_banking" type="number" id="mobile_banking" class="form-control" required placeholder="Enter Transaction Number">
                                                                                                                                                                                                                                                                                                            </div>`;
                $("#credit_card").html(ht);
            } else {
                ht = '';
                $("#credit_card").html(ht);
            }
        }

        function amount_null() {
            document.getElementById("amount").value = "";
        }

        function paymentDetails(salesId) {
            // console.log(salesId);
            $.ajax({
                url: '{{ URL::route('admin.sales.histroy', 'salesId') }}',
                type: 'GET',
                data: {
                    id: salesId
                },

            })

                .done(function (data) {

                    $("#payment_content").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
        
        //Function for add extra delivery charge modal
        function addExtraDeliveryCharge(salesId) {
            $("#extra_delivery_charge_content").html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x text-muted"></i><p style="margin-top: 10px;">Loading extra delivery charge details...</p></div>');
            $("#extraDeliveryChargeModal").modal("show");

            $.ajax({
                url: '{{ URL::route('admin.sales.extra-delivery-charge', ':id') }}'.replace(':id', salesId),
                type: 'GET',
                data: {
                    id: salesId
                },
            })
            .done(function (data) {
                if (data && data.html) {
                    $("#extra_delivery_charge_content").html(data.html);
                } else {
                    $("#extra_delivery_charge_content").html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Unable to load details.</div>');
                }
            })
            .fail(function (jqXHR, ajaxOptions, thrownError) {
                var msg = "Server not responding...";
                if (jqXHR.responseJSON && jqXHR.responseJSON.message) {
                    msg = jqXHR.responseJSON.message;
                }
                $("#extra_delivery_charge_content").html('<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ' + msg + '</div>');
            });
        }
        
        function maxValue() {
            const amountInput = document.getElementById('amount');
            const max = parseFloat(amountInput.max);
            const value = parseFloat(amountInput.value);

            if (value > max) {
                amountInput.value = max;
                alert("Amount cannot exceed the due amount: " + max);
            }
        }

        function changeOrderStatus(orderId) {
            let order_status = $(`#order_status_${orderId} option:selected`).val();
            let page = '{{ request()->page ?? 1 }}';
            let keyword = '{{ request()->keyword ?? '' }}';
            let per_page_filter = '{{ request()->per_page ?? '' }}';
            let shop_filter = '{{ request()->shop ?? '' }}';
            let warehouse_id_filter = '{{ request()->routeIs('admin.sale.by_warehouse') ? request()->route('id') : null }}';
            let reseller_id_filter = '{{ request()->routeIs('admin.sale.by_reseller') ? request()->route('id') : null }}';

            // alert(keyword);
            var result = confirm("Are You Sure?");
            if (result) {
                $.ajax({
                    url: '{{ URL::route('admin.sales.cancel-order') }}',
                    type: 'GET',
                    data: {
                        order_id: orderId,
                        order_status: order_status,
                        page: page,
                        keyword: keyword,
                        per_page_filter: per_page_filter,
                        shop_filter: shop_filter,
                        warehouse_id_filter: warehouse_id_filter,
                        reseller_id_filter: reseller_id_filter
                    },

                })
                    .done(function (data) {
                        if (data.status) {
                            window.location.href = data.redirect_url;
                        } else {
                            alert(data.message);
                        }
                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

        }
        // $(document).ready(function() {
        // var table = $('#example').DataTable({
        // responsive: true
        // });


        // });
        // Preserve scroll position
        let scrollTimeout;
        $(window).on("scroll", function () {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(function () {
                localStorage.setItem("sales_list_scroll_pos", $(window).scrollTop());
            }, 100);
        });

        $(document).ready(function () {
            var scrollPos = localStorage.getItem("sales_list_scroll_pos");
            var highlightedRow = $('.highlight-row');

            if (highlightedRow.length > 0) {
                $('html, body').animate({
                    scrollTop: highlightedRow.offset().top - 200
                }, 500);
            } else if (scrollPos) {
                $(window).scrollTop(scrollPos);
            }
            // Highlight clicked row (Using event delegation for DataTables compatibility)
            $('#tbody').on('click', '.sales-row', function () {
                $(this).addClass('clicked-row').siblings().removeClass('clicked-row');
            });

        });
    </script>

    <div class="modal fade" id="courierModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Select Courier</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <a href="#" id="sendToRedxBtn" class="btn btn-primary mb-2" style="width: 100%;">
                        <i class="fa fa-file-text-o"></i> Send to RedX
                    </a>
                    <a href="#" id="sendToPaperflyBtn" class="btn btn-success" style="width: 100%;">
                        <i class="fa fa-file-text-o"></i> Send to Paperfly
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function setCourierLinks(redxUrl, paperflyUrl) {
            $('#sendToRedxBtn').attr('href', redxUrl);
            $('#sendToPaperflyBtn').attr('href', paperflyUrl);
        }
    </script>
@endpush