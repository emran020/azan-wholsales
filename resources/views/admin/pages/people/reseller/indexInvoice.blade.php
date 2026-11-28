@extends('admin.layouts.master')
@section('title')
    Reseller List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Invoices</a></li>
                <li class="active">List Invoices</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue" style="float: left;"><i class="fa-fw fa fa-folder-open"></i>Invoices::
                {{ $reseller_info->name }}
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
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="{{ route('admin.reseller.create_invoice', $reseller_id) }}">
                                    <i class="fa fa-plus"></i>Add Invoice </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-excel-o"></i>Export to Excel file
                                </a>
                            </li>
                            <li>
                                <a href="#">
                                    <i class="fa fa-file-pdf-o"></i>Download to Pdf file
                                </a>
                            </li>
                            <li class="divider"></li>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">Please use the table below to navigate
                        or filter the results. You can download the table as
                        excel and pdf.
                    </p>
                    <div id="form" style="display: {{ request()->search == '1' ? 'block' : 'none' }};">

                        <form action="{{ route('admin.resellers.index') }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="add_reseller">Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ request()->name }}"
                                            id="add_reseller" placeholder="Enter Resellers Name " autocomplete="on">

                                        <input type="hidden" id="reseller_id" name="reseller_id"
                                            value="{{ request()->reseller_id }}">


                                    </div>
                                </div>


                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="email">Email</label>
                                        <input type="email" name="email" value="{{ request()->email }}" class="form-control"
                                            id="email">
                                    </div>
                                </div>
                                <div class="col-sm-3">
                                    <div class="form-group">
                                        <label for="phone">Phone</label>
                                        <input type="text" name="phone" value="{{ request()->phone }}" class="form-control"
                                            id="phone">
                                    </div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-group">
                                        <label for="sub">&nbsp;</label>
                                        <input type="submit" id="sub" name="submit_report" value="Submit"
                                            class="form-control btn btn-primary input-xs">
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>

                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL </th>
                                    <th>Date</th>
                                    <th>Reseller Name</th>
                                    <th>Store Name</th>
                                    <th>Sale ids</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($invoices as $invoice)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td onClick="saleDetails({{ $invoice->id }})" data-toggle="modal"
                                            data-target="#modalDetails" tabindex="-1">
                                            {{ $invoice->created_at }}
                                        </td>

                                        <td onClick="saleDetails({{ $invoice->id }})" data-toggle="modal"
                                            data-target="#modalDetails" tabindex="-1">
                                            {{ $invoice->reseller?->name }}
                                        </td>

                                        <td onClick="saleDetails({{ $invoice->id }})" data-toggle="modal"
                                            data-target="#modalDetails" tabindex="-1">
                                            {{ $invoice->resellerStore ? $invoice->resellerStore->store_name : 'No Store Assigned' }}
                                        </td>

                                        <td style="width:40%;" onClick="saleDetails({{ $invoice->id }})" data-toggle="modal"
                                            data-target="#modalDetails" tabindex="-1">
                                            @php 
                                                $saleIds = explode(',', $invoice->sale_ids);
                                            @endphp

                                            @foreach($saleIds as $id)
                                                {{ $id }},
                                            @endforeach
                                        </td>

                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.reseller.invoice_details', $invoice->id) }}">
                                                            <i class="fa fa-file-text-o"></i> Invoice Details
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="{{ route('admin.reseller.edit_invoice', $invoice->id) }}">
                                                            <i class="fa fa-edit"></i>Edit Invoice
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.reseller.create_invoice', $invoice->id) }}">
                                                            <i class="fa fa-download"></i>Create Invoice
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a
                                                            href="{{ route('admin.reseller.invoice_paymentout_create', $invoice->id) }}">
                                                            <i class="fa fa-save"></i>Reseller Payment Out
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.reseller.invoice-excel', $invoice->id) }}">
                                                            <i class="fa fa-file-excel-o"></i>Reseller Invoice Excel
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a href="{{ route('admin.reseller.invoice-pdf', $invoice->id) }}">
                                                            <i class="fa fa-file-pdf-o"></i>Reseller Invoice PDF
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <a class="" href="#" onclick="
                                                                        var result = confirm('Are you sure you want to delete this record?');
                                                                        if(result){
                                                                        event.preventDefault();
                                                                        document.getElementById('delete-form-{{ $invoice->id }}').submit();
                                                                        }">
                                                            <i class="fa fa-trash-o"></i> Delete Reseller
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $invoice->id }}"
                                                            action="{{ route('admin.resellers.destroy', [$invoice->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                    </li>

                                                </ul>
                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $invoices->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Show Modal --}}

    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="min-height:50px;">
                    <h5 class="modal-title" id="modalLabel">Details</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                    <button type="button" class="btn btn-xs btn-default no-print pull-right"
                        style="margin-right:15px; margin-top: -10px;" onclick="printDiv('printableArea')">
                        <i class="fa fa-print"></i> Print
                    </button>

                    {{-- <a href="{{ route('admin.reseller.invoice_print', $invoice->id) }}"
                        class="btn btn-xs btn-default no-print pull-right" style="margin-right:15px; margin-top: -10px;"
                        target="_blank"> <i class="fa fa-print"></i>
                        Print
                    </a> --}}
                </div>
                <!-- script for print -->
                <script type="text/javascript">
                    $(document).ready(function () {
                        $('.tip').tooltip();
                    });

                    function printDiv(divName) {
                        var printContents = document.getElementById(divName).innerHTML;
                        var originalContents = document.body.innerHTML;

                        document.body.innerHTML = printContents;

                        window.print();

                        document.body.innerHTML = originalContents;
                        location.reload(); // Reload the page to restore modal functionality
                    }
                </script>


                <div class="modal-body" id="details_content">
                    <!-- Content will be loaded here -->
                </div>


                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    {{-- End Show Modal --}}
@endsection

@push('styles')
    <style>
        @media print {
            body, body.modal-open {
                overflow: visible !important;
                height: auto !important;
            }

            .table-responsive,
            .modal-body,
            #printableArea {
                overflow: visible !important;
            }

            table, table.print-table {
                width: 100% !important;
                max-width: 100% !important;
                table-layout: auto !important;
            }

            table.print-table td, table.print-table th {
                white-space: normal !important;
                word-wrap: break-word !important;
            }

            .table th {
                background-color: #428BCA !important;
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function editResellerModal(resellerId) {
            // console.log(customerId);
            $.ajax({
                url: '{{ URL::route('admin.resellers.edit', 'resellerId') }}',
                type: 'GET',
                data: {
                    id: resellerId
                },

            })

                .done(function (data) {

                    $("#UpdateResellerFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }

        function saleDetails(invoiceId) {
            if (!invoiceId) {
                alert('Invalid invoice ID.');
                return;
            }

            $.ajax({
                url: '{{ route('admin.reseller.invoice_show', ':id') }}'.replace(':id', invoiceId),
                type: 'GET',
                data: {},

                success: function (data) {
                    $("#details_content").html(data.html); // Load content into modal body
                    $('#modalDetails').modal('show'); // Show modal
                },
                error: function (jqXHR, ajaxOptions, thrownError) {
                    alert("Server not responding...");
                }
            });
        }



        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });

        });


        function getArea() {
            var district_id = $('#district_id').val();
            // console.log(district_id);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function (response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function (key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        //console.log(value);
                    });
                    ht += '</select>';
                    //$('#ar').hide();
                    //$('#area').html(ht);
                    $('#ar').html(ht);

                }
            });
        }

        function getAreaEdit() {
            var district_id = $('#edit_district_id').val();
            // console.log(district_id_modal);
            $.ajax({
                type: "get",
                url: "{{ route('admin.people.getArea') }}",
                data: {
                    district_id
                },
                dataType: "json",
                success: function (response) {
                    // console.log(response.area);
                    var ht = '<select class="form-control" name="area_id" id="edit_area_id" required>' +
                        '<option value="">Selecet Area</option>';
                    $.each(response.area, function (key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += '</select>';
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }

        $("#email").keyup(function () {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'email',
                    colum_value: email
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#email_error").html(' ');
                    } else {
                        $("#email_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        $("#phone").keyup(function () {
            var phone = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.reseller_email') }}",
                data: {
                    table_name: 'resellers',
                    colum_name: 'phone',
                    colum_value: phone
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (res) {
                    // console.log(res);
                    if (res == 0) {
                        $("#phone_error").html(' ');
                    } else {
                        $("#phone_error").html('<b style="color:red;">' + 'It has already been used!' +
                            '</b><br/>');
                    }

                }
            });

        });

        function getResellerID(resellerID) {
            // console.log(resellerID);
            $('#deactive_reseller_id').val(resellerID);
            $('#active_reseller_id').val(resellerID);
        }
    </script>

    <script type="text/javascript">
        $(document).ready(function () {
            // $('#form').hide();
            $('.toggle_down').click(function () {
                $("#form").slideDown();
                return false;
            });
            $('.toggle_up').click(function () {
                $("#form").slideUp();
                return false;
            });
        });

        $("#add_reseller").autocomplete({

            minLength: 2,
            source: function (request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.reseller.search_product_for_people') }}',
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
            open: function (event) { },
            close: function () { },
            focus: function (event, ui) {

            },
            open: function () {
                //$('.ui-autocomplete').prepend('<li class="ui-menu-item"><div id="ui-id-45644" tabindex="-1" style="color:#2eaae1;" class="ui-menu-item-wrapper" onclick="getLocation();"><i class="fas fa-location-arrow" style="margin-top:3px"></i> Near Me</div></li>');
            },
            select: function (event, ui) {
                var product_id = ui.item.data;
                // console.log(product_id);
                $("#reseller_id").val(product_id);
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
    </script>
@endpush