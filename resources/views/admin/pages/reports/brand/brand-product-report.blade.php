@extends('admin.layouts.master')
@section('title')
    Products Wise Brand Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="{{ route('admin.report.brand_report') }}">Brands Report</a></li>
                <li class="active">Products Wise Report</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="margin-bottom-10" style="margin-bottom: 12px;">
        <ul class="nav nav-tabs">
            <li class="{{ request()->routeIs('admin.report.brand_report') ? 'active' : '' }}">
                <a href="{{ route('admin.report.brand_report') }}">
                    <i class="fa fa-cubes"></i> Brand Wise Report
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.report.brand_product_report') ? 'active' : '' }}">
                <a href="{{ route('admin.report.brand_product_report') }}">
                    <i class="fa fa-barcode"></i> Products Wise Report
                </a>
            </li>
        </ul>
    </div>

    <div class="box brand-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-barcode"></i>Products Wise Report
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
                        <a href="{{ route('admin.report.brand_product_report_csv', request()->query()) }}" class="tip" title=""
                            data-original-title="Download as CSV">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.brand_product_report_pdf', request()->query()) }}" class="tip" title=""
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

                    <div id="form" style="display: {{ request()->hasAny(['search', 'brand_id', 'warehouse_id', 'group_by', 'sold_sort', 'purchase_sort', 'start_date', 'end_date']) ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.brand_product_report') }}" method="GET">
                            <input type="hidden" name="search" value="1">
                            <input type="hidden" name="per_page" value="{{ $perPageInput ?? 25 }}">
                            <div class="row">
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="brand_id">Brand</label>
                                        <select name="brand_id" class="form-control select input-xs" id="brand_id">
                                            <option value="">All Brands</option>
                                            @foreach ($brand as $item)
                                                <option value="{{ $item->id }}" {{ request('brand_id') == $item->id ? 'selected' : '' }}>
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
                                            <option value="">All Warehouses</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}" {{ request('warehouse_id') == $item->id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="group_by">Group By / View Mode</label>
                                        <select name="group_by" id="group_by" class="form-control input-xs">
                                            <option value="1" {{ $groupBy !== '0' ? 'selected' : '' }}>Group by Product (All Warehouses)</option>
                                            <option value="0" {{ $groupBy === '0' ? 'selected' : '' }}>Warehouse-wise</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="sold_sort">Sold Quantity Sort</label>
                                        <select name="sold_sort" id="sold_sort" class="form-control input-xs">
                                            <option value="">Default</option>
                                            <option value="asc" {{ $soldSort === 'asc' ? 'selected' : '' }}>Low to High (ASC)</option>
                                            <option value="desc" {{ $soldSort === 'desc' ? 'selected' : '' }}>High to Low (DESC)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control"
                                            id="start_date">
                                    </div>
                                </div>

                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                                            class="form-control" id="end_date">
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <div>
                                            <button type="submit" id="sub" class="btn btn-primary input-xs">
                                                <i class="fa fa-filter"></i> Submit
                                            </button>
                                            <a href="{{ route('admin.report.brand_product_report') }}"
                                                class="btn btn-danger input-xs" style="margin-left: 5px;">
                                                <i class="fa fa-refresh"></i> Clear
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="clearfix"></div>

                    <div class="row" style="margin-bottom: 10px;">
                        <div class="col-sm-3 col-md-2">
                            <label for="per_page_select" style="font-weight: normal; display: flex; align-items: center; gap: 6px; margin-bottom: 0;">
                                <span>Show</span>
                                <select id="per_page_select" class="form-control input-sm" style="width: 85px; display: inline-block;" onchange="changePerPage(this.value)">
                                    @foreach ([10, 25, 50, 100, 250, 500, 'all'] as $option)
                                        <option value="{{ $option }}" {{ (string) ($perPageInput ?? 25) === (string) $option ? 'selected' : '' }}>
                                            {{ $option === 'all' ? 'All' : $option }}
                                        </option>
                                    @endforeach
                                </select>
                                <span>entries</span>
                            </label>
                        </div>
                    </div>

                    <div class="table-responsive">

                        <table id="brandProductTable"
                            class="table table-striped table-bordered table-condensed reports-table">
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 60px;">SL</th>
                                    <th>Product Name</th>
                                    <th>Brand Name</th>
                                    <th class="text-right" style="white-space: nowrap;">
                                        <a href="{{ request()->fullUrlWithQuery(['purchase_sort' => ($purchaseSort ?? '') === 'desc' ? 'asc' : 'desc', 'sold_sort' => null, 'search' => 1]) }}"
                                            style="color: inherit; text-decoration: none; display: inline-block;">
                                            Purchase Quantity
                                            @if (($purchaseSort ?? '') === 'asc')
                                                <i class="fa fa-sort-amount-asc text-primary"></i>
                                            @elseif (($purchaseSort ?? '') === 'desc')
                                                <i class="fa fa-sort-amount-desc text-primary"></i>
                                            @else
                                                <i class="fa fa-sort text-muted" style="opacity: 0.5;"></i>
                                            @endif
                                        </a>
                                    </th>
                                    @if (!empty($showTransferColumn))
                                        <th class="text-right">Transfer In</th>
                                        <th class="text-right">Transfer Out</th>
                                    @endif
                                    <th class="text-right" style="white-space: nowrap;">
                                        <a href="{{ request()->fullUrlWithQuery(['sold_sort' => $soldSort === 'desc' ? 'asc' : 'desc', 'purchase_sort' => null, 'search' => 1]) }}"
                                            style="color: inherit; text-decoration: none; display: inline-block;">
                                            Sold Quantity
                                            @if ($soldSort === 'asc')
                                                <i class="fa fa-sort-amount-asc text-primary"></i>
                                            @elseif ($soldSort === 'desc')
                                                <i class="fa fa-sort-amount-desc text-primary"></i>
                                            @else
                                                <i class="fa fa-sort text-muted" style="opacity: 0.5;"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="text-right">Combo Sale</th>
                                    <th class="text-right">Adj. Add Qty</th>
                                    <th class="text-right">Adj. Sub Qty</th>
                                    <th class="text-right">Remaining Quantity</th>
                                </tr>
                            </thead>
                            @php
                                $totalPurchaseQty = 0;
                                $totalTransferInQty = 0;
                                $totalTransferOutQty = 0;
                                $totalSoldQty = 0;
                                $totalComboSoldQty = 0;
                                $totalAdjAddQty = 0;
                                $totalAdjSubQty = 0;
                                $totalRemainingQty = 0;
                                $countedProductIds = [];
                            @endphp
                            <tbody>
                                @forelse ($products as $item)
                                    @php
                                        $purchaseQty = (float) ($item->purchase_qty ?? 0);
                                        $transferInQty = (float) ($item->transfer_in_qty ?? 0);
                                        $transferOutQty = (float) ($item->transfer_out_qty ?? 0);
                                        $soldQty = (float) ($item->sold_qty ?? 0);
                                        $comboSoldQty = (float) ($item->combo_sold_qty ?? 0);
                                        $adjAddQty = (float) ($item->adj_add_qty ?? 0);
                                        $adjSubQty = (float) ($item->adj_sub_qty ?? 0);
                                        $remainingQty = (float) ($item->remaining_qty ?? 0);

                                        if (!in_array($item->id, $countedProductIds, true)) {
                                            $totalPurchaseQty += $purchaseQty;
                                            $countedProductIds[] = $item->id;
                                        }
                                        $totalTransferInQty += $transferInQty;
                                        $totalTransferOutQty += $transferOutQty;
                                        $totalSoldQty += $soldQty;
                                        $totalComboSoldQty += $comboSoldQty;
                                        $totalAdjAddQty += $adjAddQty;
                                        $totalAdjSubQty += $adjSubQty;
                                        $totalRemainingQty += $remainingQty;
                                    @endphp
                                    <tr onClick="productDetails({{ $item->id }})" data-toggle="modal"
                                        data-target="#modalDetails">
                                        <td class="text-center">{{ ($products->currentPage() - 1) * $products->perPage() + $loop->iteration }}</td>
                                        <td>
                                            {{ $item->product_name }}
                                            @if (!empty($item->warehouse_name))
                                                <span class="label label-info" style="margin-left: 5px;">
                                                    {{ ucfirst($item->warehouse_name) }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $item->brand_name }}</td>
                                        <td class="text-right">{{ (int) $purchaseQty == $purchaseQty ? (int) $purchaseQty : number_format($purchaseQty, 2) }}</td>
                                        @if (!empty($showTransferColumn))
                                            <td class="text-right">{{ (int) $transferInQty == $transferInQty ? (int) $transferInQty : number_format($transferInQty, 2) }}</td>
                                            <td class="text-right">{{ (int) $transferOutQty == $transferOutQty ? (int) $transferOutQty : number_format($transferOutQty, 2) }}</td>
                                        @endif
                                        <td class="text-right">{{ (int) $soldQty == $soldQty ? (int) $soldQty : number_format($soldQty, 2) }}</td>
                                        <td class="text-right">{{ (int) $comboSoldQty == $comboSoldQty ? (int) $comboSoldQty : number_format($comboSoldQty, 2) }}</td>
                                        <td class="text-right">{{ (int) $adjAddQty == $adjAddQty ? (int) $adjAddQty : number_format($adjAddQty, 2) }}</td>
                                        <td class="text-right">{{ (int) $adjSubQty == $adjSubQty ? (int) $adjSubQty : number_format($adjSubQty, 2) }}</td>
                                        <td class="text-right">{{ (int) $remainingQty == $remainingQty ? (int) $remainingQty : number_format($remainingQty, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ !empty($showTransferColumn) ? 11 : 9 }}" class="text-center">No records found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Total</th>
                                    <th class="text-right">{{ (int) $totalPurchaseQty == $totalPurchaseQty ? (int) $totalPurchaseQty : number_format($totalPurchaseQty, 2) }}</th>
                                    @if (!empty($showTransferColumn))
                                        <th class="text-right">{{ (int) $totalTransferInQty == $totalTransferInQty ? (int) $totalTransferInQty : number_format($totalTransferInQty, 2) }}</th>
                                        <th class="text-right">{{ (int) $totalTransferOutQty == $totalTransferOutQty ? (int) $totalTransferOutQty : number_format($totalTransferOutQty, 2) }}</th>
                                    @endif
                                    <th class="text-right">{{ (int) $totalSoldQty == $totalSoldQty ? (int) $totalSoldQty : number_format($totalSoldQty, 2) }}</th>
                                    <th class="text-right">{{ (int) $totalComboSoldQty == $totalComboSoldQty ? (int) $totalComboSoldQty : number_format($totalComboSoldQty, 2) }}</th>
                                    <th class="text-right">{{ (int) $totalAdjAddQty == $totalAdjAddQty ? (int) $totalAdjAddQty : number_format($totalAdjAddQty, 2) }}</th>
                                    <th class="text-right">{{ (int) $totalAdjSubQty == $totalAdjSubQty ? (int) $totalAdjSubQty : number_format($totalAdjSubQty, 2) }}</th>
                                    <th class="text-right">{{ (int) $totalRemainingQty == $totalRemainingQty ? (int) $totalRemainingQty : number_format($totalRemainingQty, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>

                        <div class="row">
                            <div class="col-sm-6 col-md-6" style="margin-top: 20px;">
                                Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of {{ $products->total() }} entries
                            </div>
                            <div class="text-right col-sm-6 col-md-6">
                                {{ $products->links() }}
                            </div>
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
                        <i class="fa fa-print"></i> Print
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Product Details</h4>
                </div>
                <div class="modal-body">
                    <span id="details_content"></span>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });

        function changePerPage(perPage) {
            var url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            url.searchParams.delete('page');
            window.location.href = url.toString();
        }

        $('#image').click(function() {
            html2canvas($('.brand-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'brand-products-wise-report.jpg';
                    a.click();
                }
            });
        });

        function productDetails(productId) {
            $("#details_content").html('<div class="text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x"></i></div>');
            $.ajax({
                url: '{{ route('admin.products.show', ':ID') }}'.replace(':ID', productId),
                type: 'GET',
                data: {
                    id: productId
                },
            })
            .done(function(data) {
                $("#details_content").html(data.html);
            })
            .fail(function(jqXHR, ajaxOptions, thrownError) {
                alert("server not responding....");
            });
        }
    </script>
@endpush
