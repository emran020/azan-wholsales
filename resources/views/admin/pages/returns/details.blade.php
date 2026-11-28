@extends('admin.layouts.master')
@section('title')
    Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Return</a></li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-content">
            <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                onclick="window.print();">
                <i class="fa fa-print"></i> Print </button>
            <div class="text-center" style="margin-bottom:20px;">
                <img src="{{ media_url($return_details->warehouse->photo) }}"
                    alt="{{ $return_details->warehouse->name }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-4">
                        Date: {{ $return_details->return_date }}
                        <br>Reference: {{ $return_details->reference_no }}
                        @php
                            if ($return_details->order_id) {
                                $extrastr = $return_details->order_id;
                               if (strlen($return_details->order_id) < 6) {
									$extrastr = substr('000000', 0, floor(6 - strlen($return_details->order_id)));
								}else{
									$extrastr = substr('0000000', 0, floor(7 - strlen($return_details->order_id)));
								}
                                $order_id =
                                    'ORD-' .
                                    date('Ymd', strtotime($return_details ? $return_details->return_date : '')) .
                                    '-' .
                                    $extrastr .
                                    $return_details->order_id;
                            } else {
                                $extrastr = $return_details->id;
                                if (strlen($return_details->order_id) < 6) {
                                    $extrastr = substr('000000', 0, floor(6 - strlen($return_details->id)));
                                }
                                $order_id =
                                    'ORDWOID-' .
                                    date('Ymd', strtotime($return_details ? $return_details->return_date : '')) .
                                    '-' .
                                    $extrastr .
                                    $return_details->id;
                            }
                        @endphp
                        <br>Order ID: {{ $order_id }}


                    </div>
                    <div class="col-xs-6 pull-right text-right order_barcodes">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorSVG();
                        @endphp

                        {!! $generator->getBarcode(
                            'ORD-' . date('Ymd', strtotime($return_details->created_at)) . '-' . $return_details->id,
                            $generator::TYPE_CODE_128,
                            1,
                            35,
                        ) !!}
                        {!! QrCode::size(100)->generate(route('admin.returns.show', $return_details->id)) !!}
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <h3 class="text-center" style="font-weight: bold">Return Products Details</h3>
            <div class="row">
                <div class="col-xs-6">
                    <h3 style="margin-top:10px;">{{ ucfirst($return_details->warehouse->name) }} </h3>
                    <p>Email: {{ $return_details->warehouse->email }}</p>
                    <p>Tel: {{ $return_details->warehouse->phone }}</p>
                    <p>Address: {{ $return_details->warehouse->address }}</p>
                </div>
				 <div class="col-xs-6">
                    <b>Name:</b><h3 style="margin-top:10px;">{{ ucfirst($return_details->customer->name) }} </h3>
                    <p>Email: {{ $return_details->customer->email }}</p>
                    <p>Tel: {{ $return_details->customer->phone }}</p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped order-table">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Description</th>
                            {{-- <th>Unit Price</th> --}}
                            <th>Sale Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalItemQuantity = 0;
                            $totalItemAmount = 0;
                        @endphp
                        @forelse ($return_details->product_return_item as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td style="text-align:left;" onClick="productDetails({{ $item->product_id }})"
                                    data-toggle="modal" data-target="#modalDetails">
                                    {{ $item->product_sku }} - {{ $item->product->name }}
                                </td>
                                {{-- <td class="text-center">{{ $item->unit_price }}</td> --}}
                                <td class="text-center">{{ $item->price }}</td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right">{{ number_format($item->total_amount, 2) }}</td>
                            </tr>
                            @php
                                $totalItemQuantity += $item->quantity;
                                $totalItemAmount += $item->total_amount;
                            @endphp
                        @empty
                        @endforelse
                    </tbody>
                    <tfoot>
                        @php
                            $hasDeliveryCharge = isset($return_details->delivery_charge_amount);
                            $withDeliveryCharge = (bool) ($return_details->is_with_delivery_charge ?? false);
                            $deliveryCharge = (float) ($return_details->delivery_charge_amount ?? 0);

                            $hasDiscount = isset($return_details->discount_amount);
                            $withDiscount = (bool) ($return_details->is_with_discount ?? false);
                            $discountAmount = (float) ($return_details->discount_amount ?? 0);

                            $subtotalAmount = $totalItemAmount > 0 ? $totalItemAmount : ((float) ($return_details->total_amount ?? 0) + $discountAmount);
                            $netItemsTotal = (float) ($return_details->total_amount ?? 0);
                            $grandTotal = $withDeliveryCharge ? ($netItemsTotal + $deliveryCharge) : $netItemsTotal;
                            $showBreakdown = ($discountAmount > 0) || ($withDeliveryCharge && $deliveryCharge > 0);
                        @endphp
                        <tr>
                            <td colspan="3" style="text-align:right; font-weight:bold;">
                                {{ $showBreakdown ? 'Subtotal:' : 'Total:' }}
                            </td>
                            <td style="text-align:right; font-weight:bold;">
                                {{ number_format($totalItemQuantity, 2) }}
                            </td>
                            <td style="text-align:right; font-weight:bold;">
                                {{ number_format($subtotalAmount, 2) }}
                            </td>
                        </tr>
                        @if ($discountAmount > 0)
                            <tr>
                                <td colspan="4" style="text-align:right; font-weight:bold;">
                                    Discount Amount:
                                </td>
                                <td style="text-align:right; font-weight:bold;">
                                    {{ number_format($discountAmount, 2) }}
                                </td>
                            </tr>
                        @endif
                        @if ($hasDeliveryCharge)
                            <tr>
                                <td colspan="4" style="text-align:right; font-weight:bold;">
                                    Delivery Charge {{ $withDeliveryCharge ? '(Included)' : '(Not Included)' }}:
                                </td>
                                <td style="text-align:right; font-weight:bold;">
                                    {{ number_format($deliveryCharge, 2) }}
                                </td>
                            </tr>
                        @endif
                        @if ($showBreakdown)
                            <tr>
                                <td colspan="4" style="text-align:right; font-weight:bold;">
                                    Grand Total:
                                </td>
                                <td style="text-align:right; font-weight:bold;">
                                    {{ number_format($grandTotal, 2) }}
                                </td>
                            </tr>
                        @endif
                    </tfoot>
                </table>
            </div>
            <div class="row">
                <div class="col-xs-12">
                </div>
                <div class="col-xs-4 pull-left">
                    <p>Created by: {{ $return_details->user?->name }} </p>
                    <p>Updated by: {{ $return_details->user?->name }} </p>
                    <p>&nbsp;</p>
                    <hr>
                    <p>Stamp &amp; Signature</p>
                </div>
                <div class="col-xs-4 col-xs-offset-1 pull-right">
                    <p>Received by: </p>
                    <p>&nbsp;</p>
                    <p>&nbsp;</p>
                    <hr>
                    <p>Stamp &amp; Signature</p>
                </div>
            </div>
            <div class="buttons">
                <div class="btn-group btn-group-justified">
                    <div class="btn-group">
                        <a href="" data-toggle="modal" data-target="#myModal2" class="tip btn btn-primary"
                            title="" data-original-title="Email">
                            <i class="fa fa-envelope-o"></i>
                            <span class="hidden-sm hidden-xs">Email</span>
                        </a>
                    </div>
                    <div class="btn-group">
                        <a href="" class="tip btn btn-primary" title="" data-original-title="Download as PDF">
                            <i class="fa fa-download"></i>
                            <span class="hidden-sm hidden-xs">PDF</span>
                        </a>
                    </div>
                    @can('returns-edit')
                    <div class="btn-group">
                        <a href="" class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i>
                            <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div>
                    @endcan
                    @can('returns-delete')
                    <div class="btn-group">
                        <a href="#" class="tip btn btn-danger" title="" data-original-title="<b>Delete</b>"
                            onclick="var result = confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $return_details->id }}').submit();}">
                            <i class="fa fa-trash-o"></i>
                            <span class="hidden-sm hidden-xs">Delete</span>
                        </a>

                        <form method="POST" id="delete-form-{{ $return_details->id }}"
                            action="{{ route('admin.returns.destroy', [$return_details->id]) }}">
                            {{ csrf_field() }}
                            <input type="hidden" name="_method" value="DELETE">
                        </form>
                    </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
    @include('admin.pages.product.product_details_modal')

    <style>
        .order_barcodes {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 15px;
        }

        .order_barcodes svg {
            flex-shrink: 0;
        }

        @media print {
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .no-print,
            .buttons,
            .main-header,
            .main-sidebar,
            .content-header,
            .breadcrumb,
            .btn,
            form {
                display: none !important;
            }

            body {
                background: #fff !important;
                color: #000 !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .wrapper,
            .content-wrapper {
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
                border: none !important;
            }

            .content {
                padding: 0 !important;
                margin: 0 !important;
            }

            .box {
                border: none !important;
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .box-content {
                padding: 0 !important;
            }

            .well {
                background-color: #fdfdfd !important;
                border: 1px solid #ddd !important;
                padding: 10px !important;
                margin-bottom: 15px !important;
            }

            /* Prevent SMA print.css from hiding first-child columns or tfoot */
            .table-responsive .table th:first-child,
            .table-responsive .table td:first-child,
            .order-table th:first-child,
            .order-table td:first-child,
            table.order-table th,
            table.order-table td,
            .table th,
            .table td {
                display: table-cell !important;
            }

            .table-responsive .table tfoot,
            .order-table tfoot,
            table.order-table tfoot,
            .table tfoot,
            tfoot {
                display: table-row-group !important;
            }

            .table-responsive {
                overflow: visible !important;
                width: 100% !important;
            }

            table.order-table {
                width: 100% !important;
                border-collapse: collapse !important;
                margin-top: 15px !important;
                margin-bottom: 15px !important;
            }

            table.order-table th,
            table.order-table td {
                border: 1px solid #333 !important;
                padding: 6px 8px !important;
                font-size: 12px !important;
                color: #000 !important;
                vertical-align: middle !important;
            }

            table.order-table th {
                background-color: #f2f2f2 !important;
                font-weight: bold !important;
            }

            .table-striped>tbody>tr:nth-of-type(odd) {
                background-color: #fcfcfc !important;
            }

            hr {
                border-top: 1px solid #333 !important;
                margin-top: 5px !important;
                margin-bottom: 5px !important;
            }
        }
    </style>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });


        });
    </script>
    <script>
        (jQuery);
        $.extend(true, $.fn.dataTable.defaults, {
            "oLanguage": {
                "sEmptyTable": "No data available in table",
                "sInfo": "Showing _START_ to _END_ of _TOTAL_ entries",
                "sInfoEmpty": "Showing 0 to 0 of 0 entries",
                "sInfoFiltered": "(filtered from _MAX_ total entries)",
                "sInfoPostFix": "",
                "sInfoThousands": ",",
                "sLengthMenu": "Show _MENU_ ",
                "sLoadingRecords": "Loading...",
                "sProcessing": "Processing...",
                "sSearch": "Search",
                "sZeroRecords": "No matching records found",
                "oAria": {
                    "sSortAscending": ": activate to sort column ascending",
                    "sSortDescending": ": activate to sort column descending"
                },
                "oPaginate": {
                    "sFirst": "<< First",
                    "sLast": "Last >>",
                    "sNext": "Next >",
                    "sPrevious": "< Previous"
                }
            }
        });
        // $.fn.modal.prototype.constructor.Constructor.DEFAULTS.backdrop = 'static';
    </script>
@endpush
