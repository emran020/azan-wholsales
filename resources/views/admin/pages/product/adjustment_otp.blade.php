@extends('admin.layouts.master')

@section('title')
    Quantity Adjustment
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Products</a></li>
                <li class="active">Quantity Adjustment OTP</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-filter"></i>Quantity Adjustments (OTP)</h2>
            {{-- <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.quantity_adjustments.create') }}">
                                    <i class="fa fa-plus-circle"></i> Add Adjustment</a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-plus-circle"></i> Add Adjustment by CSV</a>
                            </li>
                            <li>
                                <a href="#" id="excel" data-action="export_excel">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file</a>
                            </li>
                            <li class="divider"></li>
                            <li>
                                <a href="#" class="bpo" title="<b>Delete Products</b>"
                                    data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                                    data-html="true" data-placement="left">
                                    <i class="fa fa-trash-o"></i> Delete Products</a>
                            </li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i
                                class="icon fa fa-building-o tip" data-placement="left" title=""
                                data-original-title="Warehouses"></i></a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li><a href="#"><i class="fa fa-building-o"></i> All Warehouses</a></li>
                            <li class="divider"></li>
                            <li><a href="#"><i class="fa fa-building"></i>Azan Wholesale</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Eurasia Supplies</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Shop Eurasia Supplies</a></li>
                            <li><a href="#"><i class="fa fa-building"></i>Eurasia SKS Shop</a></li>
                        </ul>
                    </li>
                </ul>
            </div> --}}
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.</p>
                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <div id="dmpData_wrapper" class="dataTables_wrapper form-inline" role="grid">

                            <table class="table table-bordered table-condensed table-hover table-striped dataTable"
                                id="examplee" aria-describedby="dmpData_info">
                                <thead>
                                    <tr class="primary" role="row">
                                        <th class="text-center">SL</th>
                                        <th class="text-center">Date</th>
                                        <th class="text-center">OTP</th>
                                        <th class="text-center">End Time</th>
                                        <th class="text-center">Created by</th>
                                    </tr>
                                </thead>
                                <tfoot>

                                </tfoot>
                                <tbody>
                                    @foreach ($data as $item)
                                        <tr>
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center">{{ $item->created_at->format('Y-m-d') }}</td>
                                            <td class="text-center">{{ $item->otp }}</td>
                                            <td class="text-center"> {{ $item->end_time }}</td>
                                            <td class="text-center">{{ $item->user->name }}</td>

                                        </tr>
                                    @endforeach
                                </tbody>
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
    </div>
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <span id="details_content"></span>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function quantityAdjustmentDetails(qaId) {
            // console.log(qaId);
            $.ajax({
                    url: '{{ URL::route('admin.quantity_adjustments.show', 'qaId') }}',
                    type: 'GET',
                    data: {
                        id: qaId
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

        $(document).ready(function() {
            var table = $('#example').DataTable({
                responsive: true
            });

        });
    </script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
