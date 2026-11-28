@extends('admin.layouts.master')
@section('title')
    Purchase Return
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchase Return</a></li>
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
                <img src="{{ media_url($purchase_return_details->warehouse->photo) }}"
                    alt="{{ $purchase_return_details->warehouse->name }}">
            </div>
            <div class="well well-sm">
                <div class="row bold">
                    <div class="col-xs-6">Date: {{ $purchase_return_details->purchase_return_date }} <br>Reference:</div>
                    <div class="col-xs-6">
                        @php
                            $generator = new Picqer\Barcode\BarcodeGeneratorHTML();
                        @endphp
                        <div class="row">
                            <div class="col-xs-5">{!! $generator->getBarcode(
                                'ORD-' . date('Ymd', strtotime($purchase_return_details->created_at)) . '-' . $purchase_return_details->id,
                                $generator::TYPE_CODE_128,
                            ) !!}</div>
                            <div class="col-xs-2"><span>&nbsp;&nbsp;&nbsp;</span></div>
                            <div class="col-xs-5">{!! QrCode::size(100)->generate(route('admin.purchase-return.show', $purchase_return_details->id)) !!}</div>
                        </div>
                    </div>
                    <div class="clearfix"></div>
                </div>
                <div class="clearfix"></div>
            </div>
            <div class="row">
                 <h4 style="margin-bottom:10px; font-weight:bold; text-align: center;">Return Products Details</h4>
                <div class="col-xs-6">
                    <p style="margin-bottom:0px; font-weight:bold">Warehouse:</p>
                    <h3 style="margin-top:10px;">{{ ucfirst($purchase_return_details->warehouse->name) }}</h3>
                    <p>Email: {{ $purchase_return_details->warehouse->email }}</p>
                    <p>Tel: {{ $purchase_return_details->warehouse->phone }}</p>
                    <p>{{ $purchase_return_details->warehouse->address }}&nbsp;</p>
                    <p><br></p>
                </div>
                <div class="col-xs-6">
                    <p style="margin-bottom:0px; font-weight:bold">Supplier:</p>
                    <h3 style="margin-top:10px;">
                        {{ ucfirst($purchase_return_details->supplier->name ?? "N/A") }}
                    </h3>
                    <p>Email: {{ $purchase_return_details->supplier->email ?? "N/A" }}</p>
                    <p>Tel: {{ $purchase_return_details->supplier->phone ?? "N/A" }}</p>
                    <p>Address: {{ $purchase_return_details->supplier->address ?? "N/A" }}&nbsp;</p>
                    <p><br></p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped order-table">
                    <thead>
                        <tr>
                            <th class="text-center">No.</th>
                            <th class="text-center">Description</th>
                            <th class="text-center">Cost Price</th>
                            <th class="text-center">Unit Price</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $totalItemQuantity = 0;
                        @endphp
                        @forelse ($purchase_return_details->purchase_return_item as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>
                                    {{ $item->product->name }}<br>
                                    <small> SKU: {{ $item->product->sku }} </small>
                                </td>
                                <td class="text-center">{{ $item->product->cost_price }}</td>
                                <td class="text-center">{{ $item->purchase_cost }}</td>
                                <td class="text-right">{{ $item->quantity }}</td>
                                <td class="text-right">
                                    {{ $item->purchase_cost * $item->quantity }}
                                </td>
                            </tr>
                            @php
                                $totalItemQuantity += $item->quantity;
                            @endphp
                        @empty
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="text-align:right; font-weight:bold;">Total: </td>
                            <td></td>
                            <td></td>
                            <td style="text-align:right; font-weight:bold;">{{ $totalItemQuantity }}</td>
                            <td style="text-align:right; font-weight:bold;">{{ $purchase_return_details->total_amount }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
            <div class="row">
                <div class="col-xs-12">
                </div>
                <div class="col-xs-4 pull-left">
                    <p>Created by: {{ $purchase_return_details->user->name ?? 'N/A' }} </p>
                    <p>Updated by: {{ $purchase_return_details->user->name ?? 'N/A' }} </p>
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

                    {{-- <div class="btn-group">
                        <a href=""
                            class="tip btn btn-warning sledit" title="" data-original-title="Edit">
                            <i class="fa fa-edit"></i>
                            <span class="hidden-sm hidden-xs">Edit</span>
                        </a>
                    </div> --}}
                    @can('purchase-return-delete')
                        <div class="btn-group">
                            <a href="#" class="tip btn btn-danger"
                                title=""onclick="var result =confirm('Are you sure you want to delete this record?');if(result){event.preventDefault();document.getElementById('delete-form-{{ $purchase_return_details->id }}').submit();}"
                                data-original-title="<b>Delete</b>">
                                <i class="fa fa-trash-o"></i>
                                <span class="hidden-sm hidden-xs">Delete</span>
                            </a>
                            <form method="POST" id="delete-form-{{ $purchase_return_details->id }}"
                                action="{{ route('admin.purchase-return.destroy', [$purchase_return_details->id]) }}">
                                {{ csrf_field() }}
                                <input type="hidden" name="_method" value="DELETE">
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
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
