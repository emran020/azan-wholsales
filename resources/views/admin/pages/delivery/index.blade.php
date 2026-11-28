@extends('admin.layouts.master')
@section('title')
    Delivery List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li>
                    <a href="#">Home
                    </a>
                </li>
                <li class="active">Deliveries
                </li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1
                    <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )
                    </span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue">
                <i class="fa-fw fa fa-truck">
                </i>Deliveries
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title=""
                                data-original-title="Actions">
                            </i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('delivery-create')
                                <li>
                                    <a href="{{ route('admin.delivery.create') }}">
                                        <i class="fa fa-plus-circle">
                                        </i> Add Delivery
                                    </a>
                                </li>
                            @endcan
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i> Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
                            </li>
                            <li class="divider">
                            </li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate or filter the results. You can download
                        the table as excel and pdf.
                    </p>
                    @include('admin.alert_message')
                    <div id="DOData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <table id="example"
                            class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="DOData_info">
                            <thead>
                                <tr>
                                    <th> SL </th>
                                    <th> Date </th>
                                    <th> Product Order </th>
                                    <th> Delivery Man </th>
                                    <th> Status </th>
                                    <th> Status Reason </th>
                                    <th> Actions </th>
                                </tr>
                            </thead>
                            <tfoot>
                            </tfoot>
                            <tbody>
                                @foreach ($delivery as $item)
                                    {{-- {{ $item }} --}}
                                    @if ($item->product_order)
                                        <tr>
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>
                                            <td class="text-center" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                data-toggle="modal" data-target="#modalDeliveryDetails">
                                                @if ($item->product_order)
                                                    {{ $item->product_order->order_date }}
                                                @endif
                                            </td>
                                            <td class="text-center" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                data-toggle="modal" data-target="#modalDeliveryDetails">
                                                @if ($item->product_order)
                                                    @php
                                                        $extrastr = $item->product_order_id;
                                                        if (strlen($item->product_order_id) < 6) {
                                                            $extrastr = substr(
                                                                '000000',
                                                                0,
                                                                floor(6 - strlen($item->product_order_id)),
                                                            );
                                                        }
                                                    @endphp
                                                    ORD-{{ date('Ymd', strtotime($item->product_order->order_date)) . '-' . $extrastr . $item->product_order_id }}
                                                @endif
                                            </td>
                                            <td class="" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                data-toggle="modal" data-target="#modalDeliveryDetails">
                                                {{ $item->user->name }}</td>

                                            <td class="" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                data-toggle="modal" data-target="#modalDeliveryDetails">
                                                <div class="text-center">
                                                    @if ($item->delivery_status == 1)
                                                        <span class="label label-info">
                                                            {{ 'Pending' }}
                                                        </span>
                                                    @elseif($item->delivery_status == 2)
                                                        <span class="label label-success">
                                                            {{ 'Delivered' }}
                                                        </span>
                                                    @elseif($item->delivery_status == 3)
                                                        <span class="label label-warning">
                                                            {{ 'Partial' }}
                                                        </span>
                                                    @elseif($item->delivery_status == 0)
                                                        <span class="label label-danger">
                                                            {{ 'Cancel' }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center"
                                                onclick="deliveryDetails({{ $item->product_order_id }})"
                                                data-toggle="modal" data-target="#modalDeliveryDetails">
                                                @if ($item->delivery_status == 3 || $item->delivery_status == 0)
                                                    {{ $item->reason_status }}
                                                @elseif ($item->delivery_status == 2)
                                                    <i class="fa fa-check-square fa-2x"></i>
                                                @else
                                                    <i class="fa fa-spinner fa-spin fa-2x fa-fw"></i>
                                                @endif
                                            </td>
                                            <td class="">
                                                <div class="text-center">
                                                    <div class="btn-group text-left">
                                                        <button type="button"
                                                            class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                            data-toggle="dropdown">Actions
                                                            <span class="caret">
                                                            </span>
                                                        </button>
                                                        <ul class="dropdown-menu pull-right" role="menu">
                                                            <li>
                                                                <a href="#"
                                                                    onclick="deliveryDetails({{ $item->product_order_id }})"
                                                                    data-toggle="modal" data-target="#modalDeliveryDetails"
                                                                    class="tip" data-original-title="Delivery Details">
                                                                    <i class="fa fa-file-text-o"> </i>
                                                                    Delivery Details
                                                                </a>
                                                            </li>
                                                            @can('delivery-edit')
                                                                <li>
                                                                    <a href="#" data-toggle="modal"
                                                                        data-target="#myModal">
                                                                        <i class="fa fa-edit"> </i>
                                                                        Edit Delivery
                                                                    </a>
                                                                </li>
                                                            @endcan
                                                            <li>
                                                                <a
                                                                    href="{{ route('admin.delivery.generatePDF', $item->product_order_id) }}">
                                                                    <i class="fa fa-file-pdf-o"> </i>
                                                                    Download as PDF
                                                                </a>
                                                            </li>
                                                            @can('delivery-delete')
                                                                <li>
                                                                    <a class="" href="#"
                                                                        onclick="
                                                                    var result = confirm('Are you sure you want to delete this record?');
                                                                    if(result){
                                                                    event.preventDefault();
                                                                    document.getElementById('delete-form-{{ $item->id }}').submit();
                                                                    }">
                                                                        <i class="fa fa-trash-o"></i>
                                                                        Delete Delivery
                                                                    </a>
                                                                    {{-- <form method="POST" id="delete-form-{{ $item->id }}"
                                                action="{{ route('admin.blogs.destroy', [$item->id]) }}">
                                                {{ csrf_field() }}
                                                <input type="hidden" name="_method" value="DELETE">
                                            </form> --}}
                                                                </li>
                                                            @endcan
                                                        </ul>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Modal Start --}}
            <div class="modal fade" id="modalDeliveryDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-lg" role="document">
                    <div class="modal-content" style="height: 700px;
                      overflow: scroll;">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                            <button type="button" class="btn btn-xs btn-default no-print pull-right"
                                style="margin-right:15px;" onclick="window.print();">
                                <i class="fa fa-print"></i> Print </button>
                            <h4 class="modal-title" id="myModalLabel">Order Details</h4>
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
            {{-- End Modal --}}
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        function deliveryDetails(orderId) {
            console.log(orderId);
            $.ajax({
                    url: '{{ URL::route('admin.delivery.show', 'orderId') }}',
                    type: 'GET',
                    data: {
                        id: orderId
                    },

                })

                .done(function(data) {

                    $("#details_content").html(data.html);
                    console.log(data);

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
@endpush
