@extends('admin.layouts.master')
@section('title')
    Category Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Category Report</a></li>
                <li class="active">Category Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box category-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Categories Report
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
                        <a href="{{ route('admin.report.category_report_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.category_report_pdf') }}" class="tip" title=""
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

                    <div id="form" style="display: {{ request()->search == '1' ? "block" : 'none' }};">

                        <form action="{{ route('admin.report.category_report') }}" method="GET">
                            {{-- @csrf --}}
                            <input type="hidden" name="search" value="1">
                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="category_id">Category</label>
                                        <select name="category_id" class="form-control select input-xs" id="category_id">
                                            <option value="" selected="selected">Select Category</option>
                                            @foreach ($categories as $item)
                                                <option value="{{ $item->id }}" {{request()->category_id  == $item->id?  'selected' : '' }}>{{ ucfirst($item->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date" value="{{ request()->start_date  }}" class="form-control"
                                            id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date" value="{{ request()->end_date ?? date('Y-m-d') }}"
                                            class="form-control" id="end_date">
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="control-label" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" class="form-control select input-xs" id="warehouse_id"
                                            title="Warehouse">
                                            <option value="" selected="selected">Select Warehouse</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}" {{request()->warehouse_id  == $item->id?  'selected' : '' }}>{{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Search"
                                            class="form-control btn btn-primary input-xs">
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
                                    <th>Category</th>
                                    <th>Purchased</th>
                                    <th>Sold</th>
                                    <th>Purchased Amount</th>
                                    <th>Sold Amount</th>
                                    <th>Profit and/or Loss</th>
                                </tr>
                            </thead>
                            @php
                                $total_sold_qty = 0;
                                $total_sold_amount = 0;
                                $total_purchased_qty = 0;
                                $total_purchased_amount = 0;
                            @endphp
                            <tbody>
                                @foreach ($data as $item)
                                    @if (isset($item->products))
                                        @forelse ($item->products as $product)
                                            @if ($product->prs_item)
                                                <tr>
                                                    <td class="">{{ $item->name }}</td>
                                                    <td class="text-right">
                                                        @php
                                                            $purchased_qty = $product->prs_item ? $product->prs_item->total_purchased : 0;
                                                            $total_purchased_qty += $purchased_qty;
                                                        @endphp
                                                        {{ $purchased_qty }}
                                                    </td>
                                                    <td class="text-right">
                                                        @php
                                                            $sold_qty = $product->ord_item ? $product->ord_item->total_sold : 0;
                                                            $total_sold_qty += $sold_qty;
                                                        @endphp
                                                        {{ $sold_qty }}
                                                    </td>
                                                    <td class="text-right">
                                                        @php
                                                            $purchased_amount = $product->prs_item ? $product->prs_item->total_purchased_amount : 0;
                                                            $total_purchased_amount += $purchased_amount;
                                                        @endphp
                                                        {{ $purchased_amount }}
                                                    </td>
                                                    <td class="text-right">
                                                        @php
                                                            $sold_amount = $product->ord_item ? $product->ord_item->total_sold_amount : 0;
                                                            $total_sold_amount += $sold_amount;
                                                        @endphp
                                                        {{ $sold_amount }}
                                                    </td>
                                                    <td class="text-right">
                                                        {{ number_format($sold_amount - $purchased_amount, 2) }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @empty
                                        @endforelse
                                    @endif
                                @endforeach

                            </tbody>
                            <tfoot>
                                {{-- <tr>
                                    <th class="text-right"></th>
                                    <th class="text-right">
                                        {{ $total_purchased_qty }}
                                    </th>
                                    <th class="text-right">
                                        {{ $total_sold_qty }}
                                    </th>
                                    <th class="text-right">
                                        {{ number_format($total_purchased_amount, 2) }}
                                    </th>
                                    <th class="text-right">
                                        {{ number_format($total_sold_amount, 2) }}
                                    </th>
                                    <th class="text-right">
                                        {{ number_format($total_sold_amount - $total_purchased_amount, 2) }}
                                    </th>
                                </tr> --}}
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
@endsection
@push('scripts')
    <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>

    <script type="text/javascript">
        $(document).ready(function() {
            //$('#form').hide();
            $('.toggle_down').click(function() {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function() {
                $("#form").slideUp();
                return false;
            });
        });

        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.category-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.category-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'category-report.jpg';
                    a.click();
                }
            });
        });

        // $(document).ready(function() {
            // var table = $('#example').DataTable({
                // responsive: true
            // });


        // });
    </script>
@endpush
