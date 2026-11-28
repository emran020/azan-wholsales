@extends('admin.layouts.master')
@section('title')
    Reseller Payment List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Resellers</a></li>
                <li class="active">Invoice Out List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Resellers Invoice List</h2>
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
                                <a href="{{ route('admin.reseller.paymentout_create', $reseller_id) }}">
                                    <i class="fa fa-plus"></i>Add Payment out </a>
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

                    @include('admin.alert_message')
                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th>Amount</th>
                                    <th>Payment By</th>
                                    <th>Payment Info</th>
                                    <th>Status</th>
                                    <th>Files</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($paymentoutlist as $paymentouts)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td>
                                            {{ $paymentouts->payment_number }}</td>
                                        <td>{{ $paymentouts->date }}</td>
                                        <td>{{ $paymentouts->amount }}</td>
                                        <td>{{ $paymentouts->payment_by }}</td>
                                        <td>
                                            {{-- {{ $paymentouts->payment_info }} --}}
                                            @php
                                                $formattedPaymentInfo = str_replace(
                                                    '<br>',
                                                    ",\n",
                                                    $paymentouts->payment_info,
                                                );
                                            @endphp
                                            <div style="line-height: 0.9; margin: -2 px;">{!! nl2br(e($formattedPaymentInfo)) !!}</div>

                                        </td>
                                        <td>{{ $paymentouts->status }}</td>
                                        <td>
                                            <a href="#">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>&nbsp;&nbsp;&nbsp;
                                            <a href="#">
                                                <i class="fa fa-file-pdf-o"></i>
                                            </a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $paymentoutlist->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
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

                .done(function(data) {

                    $("#UpdateResellerFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })

        }

        function showResellerModal(resellerId) {
            $.ajax({
                    url: '{{ URL::route('admin.resellers.show', 'resellerId') }}',
                    type: 'GET',
                    data: {
                        id: resellerId,

                    },

                })

                .done(function(data) {

                    $("#reseller_details_content").html(data.html);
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
                success: function(response) {
                    // console.log(response.area);
                    var ht = `<select class="form-control" name="area_id" required>`;
                    $.each(response.area, function(key, value) {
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
                success: function(response) {
                    // console.log(response.area);
                    var ht = '<select class="form-control" name="area_id" id="edit_area_id" required>' +
                        '<option value="">Selecet Area</option>';
                    $.each(response.area, function(key, value) {
                        ht += `<option value="${value.id}">${value.name}</option>`;
                        // console.log(value);
                    });
                    ht += '</select>';
                    $('#ar_modal').hide();
                    $('#area_modal').html(ht);

                }
            });
        }

        $("#email").keyup(function() {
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
                success: function(res) {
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

        $("#phone").keyup(function() {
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
                success: function(res) {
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

        $("#add_reseller").autocomplete({

            minLength: 2,
            source: function(request, response) {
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
