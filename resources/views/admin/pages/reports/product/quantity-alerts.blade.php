@extends('admin.layouts.master')
@section('title')
    Product Quantity Alerts
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Report</a></li>
                <li class="active">Product Quantity Alerts</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box product-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Product Quantity Alerts
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel"
                            style="display: none;">
                            <li>
                                <a href="{{ route('admin.report.product_quantity_alerts') }}">
                                    <i class="fa fa-building-o"></i>All Warehouses </a>
                            </li>
                            <li class="divider"></li>
                            @foreach ($warehouse as $item)
                                <li><a href="{{ route('admin.report.product_quantity_alerts_by_warehouse', $item->id) }}"><i
                                            class="fa fa-building"></i>{{ ucfirst($item->name) }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.product_quantity_alerts_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.product_quantity_alerts_pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    <div class="table-responsive">

                        <table id="example"
                            class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Image</th>
                                    <th>Product Sku</th>
                                    <th>Product Name</th>
                                    <th>Quantity</th>
                                    <th>Alert Qty</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($data as $item)
                                    @php
                                        $alertImage = $item->resolveFeatureImage();
                                    @endphp
                                    <tr>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $loop->iteration }}</td>
                                        <td>
                                            <div class="text-center">
                                                @if ($alertImage)
                                                    <a href="{{ $alertImage['url'] }}"
                                                        data-toggle="lightbox">
                                                        <img src="{{ $alertImage['url'] }}"
                                                            alt="" style="width:30px; height:30px;">
                                                        {{-- {{ asset('storage/images/brand') }}/{{ $brand->logo }} --}}
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">{{ $item->sku }}</td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails" style="width: 30%">{{ $item->name }}</td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            <div class="col-md-12">
                                                @php
                                                    $total_qty = 0;
                                                @endphp
                                                @forelse ($item->productPrices as $p)
                                                    @if ($p->warehouse)
                                                        @if ($item->stock_aleart >= $p->quantity)
                                                            <div class="col-md-3 text-danger">
                                                                <span>{{ ucfirst($p->warehouse->name) }}
                                                                </span><br>
                                                                <b>{{ $p->quantity }}</b>
                                                            </div>
                                                        @else
                                                            <div class="col-md-3">
                                                                <span>{{ ucfirst($p->warehouse->name) }}
                                                                </span><br>
                                                                <b>{{ $p->quantity }}</b>
                                                            </div>
                                                        @endif
                                                    @endif

                                                    @php
                                                        $total_qty += $p->quantity;
                                                    @endphp
                                                @empty
                                                    <span>Data Not Found!</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails" class="text-center">
                                            {{ $item->stock_aleart }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>

                                </tr>
                            </tfoot>
                        </table>
						<div class="row">
							<div class="col-sm-6 col-md-6"></div>
							<div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
						</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
                        <i class="fa fa-print"></i> Print </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">

                    <span id="details_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>

    <script>
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.product-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.product-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'product-report.jpg';
                    a.click();
                }
            });
        });
        // $(document).ready(function() {
            // var table = $('#example').DataTable({
                // responsive: true
            // });


        // });

        function productDetails(productId) {
            // console.log(productId);
            $.ajax({
                    url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                    type: 'GET',
                    data: {
                        id: productId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }
    </script>
@endpush
