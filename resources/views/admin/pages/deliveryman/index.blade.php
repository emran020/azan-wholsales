@extends('admin.layouts.master')
@section('title')
    Order List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li>
                    <a href="#">Home
                    </a>
                </li>
                <li class="active">Orders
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
                </i>Orders List
            </h2>
            <div class="box-icon">
                {{-- <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#">
               <i class="icon fa fa-tasks tip" data-placement="left" title="" data-original-title="Actions">
               </i>
               </a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li>
                     <a href="{{ route('admin.delivery.create') }}">
                     <i class="fa fa-file-excel-o">
                     </i> Add Delivery
                     </a>
                  </li>
                  <li>
                     <a href="#" id="excel" data-action="export_excel">
                     <i class="fa fa-file-excel-o">
                     </i> Export to Excel file
                     </a>
                  </li>
                  <li class="divider">
                  </li>
                  <li>
                     <a href="#" class="bpo" title="<b>Delete Orders</b>"
                        data-content="<p>Are you sure?</p><button type='button' class='btn btn-danger' id='delete' data-action='delete'>Yes I'm sure</a> <button class='btn bpo-close'>No</button>"
                        data-html="true" data-placement="left">
                     <i class="fa fa-trash-o">
                     </i> Delete Orders
                     </a>
                  </li>
               </ul>
            </li>
         </ul> --}}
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
                        <table id="example" class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr role="row">
                                    <th> SL </th>
                                    <th> Date </th>
                                    <th> Product Order </th>
                                    <th> Delivery Man </th>
                                    <th> Status </th>
                                    <th> Status Reason </th>
                                    <th> Actions </th>
                                </tr>
                            </thead>
                            <tfoot class="dtFilter">
                            </tfoot>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($orders as $item)
                                @if($item->product_order)
                                    <tr>
                                        <td>
                                            {{ $loop->iteration }}
                                        </td>
                                        <td class=""
                                            onclick="deliveryDetails({{ $item->product_order_id }})" data-toggle="modal"
                                            data-target="#modalDeliveryManDetails">
                                            @if($item->product_order)
                                            {{ $item->product_order->order_date }}
                                            @endif
                                        </td>
                                        <td class=""
                                            onclick="deliveryDetails({{ $item->product_order_id }})" data-toggle="modal"
                                            data-target="#modalDeliveryManDetails">
                                            @if($item->product_order)
                                            @php
                                                $extrastr = $item->product_order_id;
                                                if (strlen($item->product_order_id) < 6) {
                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->product_order_id)));
                                                }
                                            @endphp
                                            ORD-{{ date('Ymd', strtotime($item->product_order->order_date)) . '-' . $extrastr . $item->product_order_id }}
                                            @endif
                                        </td>
                                        <td class=""
                                            onclick="deliveryDetails({{ $item->product_order_id }})" data-toggle="modal"
                                            data-target="#modalDeliveryManDetails">{{ $item->user->name }}
                                        </td>
                                                                {{-- <td class="">Rasel 
                                                </td>
                                                <td class="">
                                                <p>mohakhali Dohs Dhaka   Bangladesh
                                                    <br>Tel: 01855102220 Email:
                                                </p>
                                                </td> --}}
                                        <td class="">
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
                                        <td class="text-center">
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
                                                <div class="modal-header">
                                                    <a href="#" onclick="deliveryDetails({{ $item->product_order_id }})"
                                                        data-toggle="modal" data-target="#modalDeliveryManDetails"
                                                        class="tip" data-original-title="Delivery Details"><i
                                                            class="fa fa-file-text-o"></i>
                                                    </a>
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
        </div>
    </div>
    {{-- Modal Start --}}
    <div class="modal fade" id="modalDeliveryManDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" style="height: 700px;
                             overflow: scroll;">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <button type="button" class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px;"
                        onclick="window.print();">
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
@endsection
@push('scripts')
    <script>
        function deliveryDetails(orderId) {
            console.log(orderId);
            $.ajax({
                    url: '{{ URL::route('admin.delivery_man.show', 'orderId') }}',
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
