@extends('admin.layouts.master')
@section('title')
    Purchase Report
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Purchase Report</a></li>
                <li class="active">Purchase Report </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box purchase-table">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Purchase Report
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
                        <a href="{{ route('admin.report.purchase_report.Excel') }}" class="tip" title=""
                            data-original-title="Download as XLS">
                            <i class="icon fa fa-file-excel-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="{{ route('admin.report.purchase_report.Pdf') }}" class="tip" title=""
                            data-original-title="Download as PDF">
                            <i class="icon fa fa-file-pdf-o"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a href="" id="image" class="tip" title="" data-original-title="Save as Image">
                            <i class="icon fa fa-file-picture-o"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">

            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the input fields for query your report as you want </p>
                    @include('admin.alert_message')

                    <div id="form" style="display: {{ request()->search == 1 ? 'block' : 'none' }};">

                        <form action="{{ route('admin.report.purchase_report') }}" method="GET">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="warehouse_id">Warehouse</label>
                                        <select name="warehouse_id" id="warehouse_id" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($warehouse as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ request()->warehouse_id == $item->id ? 'selected' : '' }}>
                                                    {{ ucfirst($item->name) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="start_date">Start Date</label>
                                        <input type="date" name="start_date"value="{{ request()->start_date }}"
                                            class="form-control" id="start_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="end_date">End Date</label>
                                        <input type="date" name="end_date"
                                            value="{{ request()->end_date ?? date('Y-m-d') }}" class="form-control"
                                            id="end_date">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label data-error="wrong" data-success="right" for="purchase_status">Purchase
                                            Type</label>
                                        <select name="status" id="purchase_status" class="form-control">
                                            <option value="">All</option>
                                            <option value="3" {{ request()->status == '3' ? 'selected' : '' }}>
                                                Recived</option>
                                            <option value="2" {{ request()->status == '2' ? 'selected' : '' }}>
                                                Partial</option>
                                            <option value="1" {{ request()->status == '1' ? 'selected' : '' }}>
                                                Pending</option>
                                            <option value="0" {{ request()->status == '0' ? 'selected' : '' }}>
                                                Return</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="clearfix"></div>
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Purchase ID</th>
                                    <th>Date</th>
                                    <th>Warehouse</th>
                                    <th>Purchased By</th>
                                    <th>Purchased To</th>
                                    <th>Payment Type</th>
                                    <th>Quantity</th>
                                    <th>Sub Total</th>
                                    <th>Discount </th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $quantity = 0;
                                    $total_amount = 0;
                                    $total_discount = 0;
                                @endphp
                                @forelse ($data as $item)
                                    <tr>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $loop->iteration }}</td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $extrastr = $item->id;
                                                if (strlen($item->id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                            } @endphp
                                            PRS-{{ date('Ymd', strtotime($item->purchase_date)) . '-' . $extrastr . $item->id }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">{{ $item->purchase_date }}
                                        </td>
                                        <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}</td>
                                        <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->user ? ucfirst($item->user->name) : '' }}
                                        </td>
                                        <td onClick="purchaseDetails({{ $item->id }})" data-toggle="modal"
                                            data-target="#modalDetails">
                                            {{ $item->supplier ? ucfirst($item->supplier->name) : '' }}
                                        </td>
                                        <td class="text-center" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @if ($item->payment_status == 2)
                                                <span class="label label-warning">{{ 'Partial' }}</span>
                                            @elseif($item->payment_status == 0)
                                                <span class="label label-danger">{{ 'Due' }}</span>
                                            @elseif($item->payment_status == 1)
                                                <span class="label label-success">{{ 'Paid' }}</span>
                                            @endif
                                        </td>
                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            {{ $item->total_qty }}
                                            @php
                                                $quantity += $item->total_qty;
                                            @endphp
                                        </td>

                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $total_amount += $item->total_amount;
                                            @endphp
                                            {{ number_format($item->total_amount, 2) }}
                                        </td>
                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            @php
                                                $total_discount += $item->discount_amount;
                                            @endphp
                                            {{ number_format($item->discount_amount, 2) }}
                                        </td>
                                        <td class="text-right" onClick="purchaseDetails({{ $item->id }})"
                                            data-toggle="modal" data-target="#modalDetails">
                                            
                                            {{ number_format($item->total_amount-$item->discount_amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <th class="text-center" colspan="13">Data Not Found</th>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="7">TOTAL</th>
                                    <th class="text-right">{{ $quantity }}</th>
                                    <th class="text-right">{{ number_format($total_amount, 2) }}</th>
                                    <th class="text-right">{{ number_format($total_discount, 2) }}</th>
                                    <th class="text-right">{{ number_format($total_amount-$total_discount, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 col-md-6"></div>
                        <div class="text-right col-sm-6 col-md-6"> {{ $data->links() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- end modal --}}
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
        // $(document).ready(function() {
        //     $('#image').click(function(event) {
        //         event.preventDefault();
        //         html2canvas($('.purchase-table'), {
        //             onrendered: function(canvas) {
        //                 openImg(canvas.toDataURL());
        //             }
        //         });
        //         return false;
        //     });
        // });
        $('#image').click(function() {
            html2canvas($('.purchase-table'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    // toDataURL defaults to png, so we need to request a jpeg, then convert for file download.
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'purchase-report.jpg';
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
    <script>
        function purchaseDetails(prsId) {
            // console.log(prsId);
            $.ajax({
                    url: '{{ URL::route('admin.purchase.modal', 'prsId') }}',
                    type: 'GET',
                    data: {
                        id: prsId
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
