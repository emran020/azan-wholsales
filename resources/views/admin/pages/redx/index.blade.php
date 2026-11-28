@extends('admin.layouts.master')
@section('title')
    RedX Settlement List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li class="active">RedX Settlement</li>
            </ul>
        </div>
    </div>

    @include('admin.alert_message')
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-list"></i> Pending RedX Parcels
            </h2>
        </div>
        <style>
            .highlight-row td,
            tr.clicked-row td,
            tr.clicked-row th {
                background-color: #d9f7e9 !important;
            }

            .clickable-cell {
                cursor: pointer;
            }
        </style>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Select orders to create a new RedX Settlement. Modify delivery charges if
                        necessary.</p>
                    <div class="">
                        <form id="filter-form" action="{{ route('admin.sales.redx-settlement.create') }}" method="GET">
                            <table class="table">
                                <tr>
                                    <th style="width: 150px">
                                        <select class="form-control" name="per_page" onchange="this.form.submit()" id="per_page">
                                            <option value="">Per Page</option>
                                            <option value="10" {{ (isset($per_page) && $per_page == '10') ? 'selected' : '' }}>10</option>
                                            <option value="25" {{ (isset($per_page) && $per_page == '25') ? 'selected' : '' }}>25</option>
                                            <option value="50" {{ (isset($per_page) && $per_page == '50') ? 'selected' : '' }}>50</option>
                                            <option value="100" {{ (isset($per_page) && $per_page == '100') ? 'selected' : '' }}>100</option>
                                        </select>
                                    </th>
                                    <th style="width: 180px">
                                        <input type="date" name="start_date" value="{{ $start_date ?? '' }}" class="form-control" title="Start Date">
                                    </th>
                                    <th style="width: 180px">
                                        <input type="date" name="end_date" value="{{ $end_date ?? '' }}" class="form-control" title="End Date">
                                    </th>
                                    <th style="width: 350px">
                                        <div class="input-group">
                                            <input type="text" name="keyword" value="{{ $keyword ?? '' }}" id="keyword" class="form-control"
                                                placeholder="Search..." autocomplete="off">
                                            <span class="input-group-btn">
                                                <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Filter</button>
                                                <a href="{{ route('admin.sales.redx-settlement.create') }}" class="btn btn-default"><i class="fa fa-refresh"></i> Clear</a>
                                            </span>
                                        </div>
                                    </th>
                                </tr>
                            </table>
                        </form>
                    </div>
                    <form action="{{ route('admin.sales.redx-settlement.store') }}" method="POST">
                        @csrf
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th><input type="checkbox" id="check_all"></th>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Reference No</th>
                                        <th>Customer</th>
                                        <th>Sale Status</th>
                                        <th>RedX Collection</th>
                                        <th>Delivery Charge</th>
                                        <th>RedX Delivery Charge</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td><input type="checkbox" class="order_checkbox" name="order_ids[]"
                                                    value="{{ $order->id }}"></td>
                                            <td class="clickable-cell" onClick="saleDetails({{ $order->id }}, this)"
                                                data-toggle="modal" data-target="#modalDetails">
                                                @php
                                                    $extrastr = $order->id;
                                                    if (strlen($order->id) < 6) {
                                                        $extrastr = substr('000000', 0, floor(6 - strlen($order->id)));
                                                    } else {
                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($order->id)));
                                                } @endphp
                                                ORD-{{ date('Ymd', strtotime($order->order_date)) . '-' . $extrastr . $order->id }}
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d-m-Y H:i A') }}</td>
                                            <td class="clickable-cell" onClick="saleDetails({{ $order->id }}, this)"
                                                data-toggle="modal" data-target="#modalDetails">{{ $order->reference_no }}</td>
                                            <td class="clickable-cell" onClick="saleDetails({{ $order->id }}, this)"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ ucfirst($order->name) }} <br>
                                                {{ $order->phone }} <br>
                                                @if ($order->email)
                                                    {{ $order->email }},<br>
                                                @endif
                                                <p>
                                                    @if ($order->address)
                                                        {{ $order->address }},
                                                    @endif
                                                    @if ($order->area)
                                                        {{ $order->area->name }},
                                                    @endif
                                                    @if ($order->district)
                                                        {{ $order->district->district_name }}
                                                    @endif
                                                </p>
                                            </td>
                                            <td><span class="label label-success">{{ $order->sale_status }}</span></td>
                                            <td>
                                                <input type="number" step="0.01" name="redx_collection_amount[{{ $order->id }}]"
                                                    value="{{ $order->redx_collection_amount }}"
                                                    class="form-control redx-collection-input" style="width: 100px;"
                                                    data-original-value="{{ $order->redx_collection_amount }}">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="delivery_charge[{{ $order->id }}]"
                                                    value="{{ $order->shipping_charge }}"
                                                    class="form-control delivery-charge-input" style="width: 100px;">
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="redx_delivery_charge[{{ $order->id }}]"
                                                    value="{{ $order->redx_delivery_charge }}"
                                                    class="form-control redx-delivery-charge-input" style="width: 100px;">
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="9" class="text-center">No pending RedX parcels found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="6" class="text-right">Total:</th>
                                        <th id="total_redx_collection">
                                            {{ number_format($orders->sum('redx_collection_amount'), 2) }}
                                        </th>
                                        <th id="total_delivery_charge">
                                            {{ number_format($orders->sum('shipping_charge'), 2) }}
                                        </th>
                                        <th id="total_redx_delivery_charge">
                                            {{ number_format($orders->sum('redx_delivery_charge'), 2) }}
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        @if($orders->count() > 0)
                            <div class="form-group mt-3">
                                <button type="submit" class="btn btn-success"
                                    onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()"><i
                                        class="fa fa-check"></i> Create
                                    Settlement</button>
                            </div>
                        @endif
                    </form>
                    <div class="text-right">
                        {{ $orders->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Order Details Modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <span id="details_content"></span>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            // iCheck event for 'check_all'
            $('#check_all').on('ifChecked', function () {
                $('.order_checkbox').iCheck('check');
                calculateTotal();
            });
            $('#check_all').on('ifUnchecked', function () {
                $('.order_checkbox').iCheck('uncheck');
                calculateTotal();
            });

            // iCheck event for individual checkboxes
            $('.order_checkbox').on('ifChanged', function () {
                calculateTotal();
            });

            // Standard events for number inputs
            $('.redx-collection-input, .delivery-charge-input, .redx-delivery-charge-input').on('change keyup', function () {
                calculateTotal();
            });

            function calculateTotal() {
                var totalRedx = 0;
                var totalDelivery = 0;
                var totalRedxDelivery = 0;
                $('.order_checkbox:checked').each(function () {
                    var tr = $(this).closest('tr');
                    totalRedx += parseFloat(tr.find('.redx-collection-input').val()) || 0;
                    totalDelivery += parseFloat(tr.find('.delivery-charge-input').val()) || 0;
                    totalRedxDelivery += parseFloat(tr.find('.redx-delivery-charge-input').val()) || 0;
                });
                $('#total_redx_collection').text(totalRedx.toFixed(2));
                $('#total_delivery_charge').text(totalDelivery.toFixed(2));
                $('#total_redx_delivery_charge').text(totalRedxDelivery.toFixed(2));
            }

            // Initialize total on page load
            calculateTotal();
            // Modal function
            window.saleDetails = function (saletId, element) {
                if (element) {
                    $(element).closest('tr').addClass('clicked-row').siblings().removeClass('clicked-row');
                }

                $.ajax({
                    url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                    type: 'GET',
                    data: {
                        id: saletId
                    },
                })
                    .done(function (data) {
                        $("#details_content").html(data.html);
                    })
                    .fail(function (jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    });
            }
        });
    </script>
@endpush