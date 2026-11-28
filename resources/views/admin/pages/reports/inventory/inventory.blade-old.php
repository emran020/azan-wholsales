@extends('admin.layouts.master')
@section('title')
    Inventory Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Inventory Report</a></li>
                <li class="active">Inventory Summmery </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box inventory-table">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-cubes"></i>Inventory Report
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
                        <a href="{{ route('admin.report.inventory.all_inventory_excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.inventory.all_inventory_pdf') }}" class="tip" title=""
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

                    <div id="form" style="display: block;">

                        <form action="{{ route('admin.report.inventory.details') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="warehoue_id">Warehouse </label>
                                    <select name="warehoue_id" id="warehoue_id" class="form-control" required>
                                        <option value="">Select Warehouse</option>
                                        @forelse ($warehouse as $item)
                                            <option value="{{ $item->id }}">{{ ucfirst($item->name) }}</option>
                                        @empty
                                        @endforelse
                                        <option value="all">All Warehouse</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="md-form mb-4">
                                    <label for=""> &nbsp; </label>
                                    <input type="submit" class="btn btn-info btn-block" value="Next">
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
                                    <th>Product SKU</th>
                                    <th>Product Name</th>
                                    <th>Brand</th>
                                    <th>Color</th>
                                    <th>Size</th>
                                    <th>Warehouse</th>
                                    <th>Sale Price</th>
                                    <th>Cost Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            @php
                                $total_quantity = 0;
                                $total_price = 0;
                            @endphp
                            <tbody>
                                @foreach ($products as $item)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>{{ $item->sku }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->brand_name}}</td>
                                        <td class="text-center">
                                            {{ ucfirst($item->color_name) }}
                                        </td>
                                        <td class="text-center">
                                            {{ ucfirst($item->size_name) }}</td>
                                        <td>{{ ucfirst($item->warehouse_name) }}</td>
                                        <td class="text-right">{{ $item->price }}</td>
                                        <td class="text-right">{{ $item->cost_price }}</td>
                                        <td class="text-right">{{ $item->quantity }}</td>
                                        <td class="text-right">
                                            {{ number_format($item->cost_price * $item->quantity, 2) }}</td>
                                    </tr>

                                    @php
                                        $total_quantity += $item->quantity;
                                        $total_price += $item->quantity * $item->cost_price;
                                    @endphp
                                @endforeach
                            </tbody>
                            <tfoot>
                               
								<tr>
                                    <th colspan="4" class="text-right">Total:</th>
                                    <th></th>
                                    <th></th>
                                    <th class="text-right">{{ $total_quantity }}</th>
                                    <th class="text-right">{{ number_format($total_price, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>
        <script>
            $(document).ready(function() {
                $('#form').hide();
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
            //         html2canvas($('.brand-table'), {
            //             onrendered: function(canvas) {
            //                 openImg(canvas.toDataURL());
            //             }
            //         });
            //         return false;
            //     });
            // });
            $('#image').click(function() {
                html2canvas($('.inventory-table'), {
                    onrendered: function(canvas) {
                        var a = document.createElement('a');
                        // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                        a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                        a.download = 'inventory-report.jpg';
                        a.click();
                    }
                });
            });
            $(document).ready(function() {
                var table = $('#example').DataTable({
                    responsive: true
                });


            });
        </script>
    @endpush
@endsection
