@extends('admin.layouts.master')
@section('title')
    Product Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Product Report</a></li>
                <li class="active">Product Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box product-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Products Report
            </h2>

            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="#" class="toggle_up tip" title="" data-original-title="Hide Form">
                            <i class="icon fa fa-toggle-up"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="#" class="toggle_down tip" title="" data-original-title="Show Form">
                            <i class="icon fa fa-toggle-down"></i>
                        </a>
                    </li>
                </ul>
            </div>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a href="{{ route('admin.report.product_report_excel', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.product_report_pdf', request()->query()) }}" class="tip" title=""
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

                    <p class="introtext">Please customize the report below</p>

                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.product_report') }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="category_id">Product</label>
                                        <input type="text" class="form-control" name="" value=""
                                            id="add_item" placeholder="Enter Product Name or SKU for Search"
                                            autocomplete="on">
                                        <input type="hidden" id="product_id" name="product_id"
                                            value="{{ request()->product_id }}">

                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="category_id">Category</label>
                                        <select name="category_id" class="form-control select input-xs" id="category_id">
                                            <option value="" selected="selected">Select Category</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->category_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="brand_id">Brand</label>
                                        <select name="brand_id[]" class="form-control select input-xs"
                                            id="brand_id" multiple="multiple">
                                            @foreach ($brand as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ in_array($item->id, request()->brand_id ?? []) ? 'selected' : '' }}>
                                                    {{ ucfirst($item->brand_name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs" id="warehouse_id"
                                            title="Warehouse">
                                            <option value="" selected="selected">Select Warehouse</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $item->id == request()->warehouse_id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" value="{{ request()->start_date }}"
                                            class="form-control" id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date"
                                            value="{{ request()->end_date ?? date('Y-m-d') }}" class="form-control"
                                            id="end_date">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <div class="d-flex">
                                            <input type="submit" id="sub" name="submit_report" value="Submit"
                                                class="btn btn-primary input-xs mr-2">
                                            <a href="{{ route('admin.report.product_report') }}"
                                                class="btn btn-danger input-xs">
                                                Clear
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="table-responsive">

                        <table id="example"
                            class="table table-striped table-bordered table-condensed table-hover reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Product Name</th>
                                    <th>Avg.Cost</th>
                                    <th>Last Purchase</th>
                                    <th>Purchased</th>
                                    <th>Sold</th>
                                    <th>Adj.Quantity Add</th>
                                    <th>Adj.Quantity SUBS</th>
                                    <th>Adj.Quantity Net</th>
                                    <th>Profit and/or loss</th>
                                    <th>Stock(QTY) Amt</th>
                                </tr>
                            </thead>
                            @php
                                $total_purchases = 0;
                                $total_purchase_amount = 0;
                                $total_sales = 0;
                                $total_sold_amount = 0;
                                $p_or_l = 0;
                                $totoal_stk_amount = 0;
                                $total_stk_quantity = 0;
                                $total_adjustment = 0;
                                $isPage = 0;

                            @endphp
                            <tbody>
                                @foreach ($data as $item)
                                    @if (isset($item->prs_item->total_purchase) || isset($item->ord_item->total_sold) || isset($item->combo_ord_item->total_sold))
                                        @php
                                            $isPage = 1;
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                                data-target="#modalDetails" class="tip" data-original-title="">
                                                {{ $item->sku }}--{{ $item->name }}</td>
                                            <td onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                                data-target="#modalDetails" class="tip" data-original-title="">
                                                {{ $item->cost_price }}
                                            </td>
                                            <td>
                                                {{ $item->purchase_item()->latest('id')->value('purchase_cost') ?? 'N/A' }}
                                            </td>
                                            <td class="text-right">
                                                @php
                                                    $total_purchases += $item->prs_item
                                                        ? $item->prs_item->total_purchase
                                                        : 0;
                                                @endphp
                                                ({{ $item->prs_item ? $item->prs_item->total_purchase : 0 }})
                                                <strong>
                                                    @php
                                                        $total_purchase = $item->prs_item
                                                            ? $item->prs_item->total_purchase_amount
                                                            : 0;
                                                        $total_purchase_amount += $total_purchase;
                                                    @endphp
                                                    {{ $total_purchase }}
                                                </strong>
                                            </td>

                                            <td class="text-right">
                                                @php
                                                    $total_sold_qty = ($item->ord_item ? $item->ord_item->total_sold_quantity : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold : 0);
                                                    $total_sales += $total_sold_qty;
                                                @endphp
                                                ({{ $total_sold_qty }})

                                                <strong>
                                                    @php
                                                        // $total_sold = $item->ord_item ? $item->ord_item->total_sold_amount : 0;
                                                        $total_sold = ($item->ord_item ? $item->ord_item->total_sold_amount : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold_amount : 0);

                                                        $total_sold_amount += $total_sold;
                                                    @endphp
                                                    {{ $total_sold }}
                                                </strong>

                                            </td>

                                            <!-- adjust qty-->
                                            <td class="text-right">
                                                @php
                                                    // use App\Models\QuantityAdjustmentItem;
                                                    $quantityAdjustmentQuery = App\Models\QuantityAdjustmentItem::query();

                                                    if (request()->warehouse_id) {
                                                        $quantityAdjustmentQuery->where('warehouse_id', request()->warehouse_id);
                                                    }

                                                    $adjustments = (clone $quantityAdjustmentQuery)
                                                        ->where('product_id', $item->id)
                                                        ->select('type', DB::raw('SUM(quantity) as total_quantity'))
                                                        ->groupBy('type')
                                                        ->get();

                                                    $addition = $adjustments->where('type', 'addition')->first()->total_quantity ?? 0;
                                                    $subtraction = $adjustments->where('type', 'subtraction')->first()->total_quantity ?? 0;

                                                    $net_quantity = $addition - $subtraction;
                                                @endphp
                                                {{ $addition }}
                                            </td>
                                            <td class="text-right"> {{ $subtraction }}</td>
                                            <td class="text-right"> {{ $net_quantity }}</td>

                                            <td class="text-right">
                                                <strong>
                                                    @php
                                                        $total_cost_price =
                                                            $item->cost_price *
                                                            (($item->ord_item ? $item->ord_item->total_sold : 0) + ($item->combo_ord_item ? $item->combo_ord_item->total_sold : 0));

                                                        if ($total_sold > 0) {
                                                            $profit_or_loss = $total_sold - $total_cost_price;
                                                        } else {
                                                            $profit_or_loss = 0;
                                                        }
                                                        $p_or_l += $profit_or_loss;
                                                    @endphp
                                                    {{ $profit_or_loss }}


                                                </strong>
                                            </td>
                                            <td class="text-right">
                                                @php
                                                    $stk_quantity = $item->productPrice
                                                        ? $item->productPrice->total_product_quantity
                                                        : 0;
                                                    $prs_quantity = $item->prs_item
                                                        ? $item->prs_item->total_purchase
                                                        : 0;
                                                    $sale_quantity = $total_sold_qty;
                                                    $total_stk_quantity += $stk_quantity;
                                                @endphp
                                                <strong>
                                                    @php
                                                        $stk_amount = $stk_quantity * ($item->cost_price ?? 0);
                                                        $totoal_stk_amount += $stk_amount;
                                                    @endphp
                                                    ({{ $stk_quantity }}) {{ $stk_amount }}
                                                </strong>

                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th class="text-right" colspan="3">Total</th>
                                    <th class="text-right">({{ $total_purchases }})
                                        <strong>{{ $total_purchase_amount }}</strong>
                                    </th>
                                    <th class="text-right">({{ $total_sales }})
                                        <strong>{{ $total_sold_amount }}</strong>
                                    </th>
                                    <th class="text-right">{{ $total_adjustment }}</th>
                                    <th class="text-right"></th>
                                    <th class="text-right"></th>
                                    <th class="text-right">{{ $p_or_l }}</th>
                                    <th class="text-right">({{ $total_stk_quantity }}) {{ $totoal_stk_amount }}</th>
                                </tr>
                            </tfoot>
                        </table>
                        @if ($isPage == 1)
                            <div class="row">
                                <div class="col-sm-6 col-md-6"></div>
                                <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                            </div>
                        @endif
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
    <script type="text/javascript">
        $(document).ready(function() {
            // $('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });
    </script>
    <script>
        $("#add_item").autocomplete({

            minLength: 2,
            source: function(request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.product.search_product_for_purchase') }}',
                    data: {
                        term: request.term
                    },
                    success: response,
                    dataType: 'json',
                    maxResults: 10,
                    delay: 100
                });

            },

            // response: function(event, ui){
            // ui.content.push({value: 'Near Me',data: 'Near Me',lat: '',lng: ''});
            // },
            //minLength: 2,
            autoFocus: true,
            open: function(event) {},
            close: function() {},
            focus: function(event, ui) {

            },
            open: function() {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function(event, ui) {
                var product_id = ui.item.data;
                // console.log(product_id);
                $("#product_id").val(product_id);
                // $.ajax({
                //     type: "get",
                //     url: '{{ URL::route('admin.report.report_by_product') }}',
                //     data: {
                //         product_id: product_id,
                //     },
                //     success: function(response) {
                //         console.log(response.term);
                //         // $("#add_item").val('');
                //         $("#reportResult").html(response.html);

                //     },
                //     dataType: 'json',
                //     maxResults: 10,
                //     delay: 100
                // });

            }
        });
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
