@extends('admin.layouts.master')
@section('title')
    Supplier List
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">People</a></li>
                <li class="active">Suppliers</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Supplier List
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
                                <a href="#" data-toggle="modal" data-target="#addSupllierModalForm">
                                    <i class="fa fa-plus"></i> Add Supplier </a>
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

                        <form action="{{ route('admin.suppliers.index') }}" method="GET" accept-charset="utf-8">
                            <input type="hidden" name="search" value="1">

                            <div class="row">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label for="add_customer">Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ request()->name }}"
                                            id="add_customer" placeholder="Enter Supplier Name " autocomplete="on">

                                        <input type="hidden" id="customer_id" name="supplier_id"
                                            value="{{ request()->supplier_id }}">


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
                                        SL
                                    </th>
                                    <th>Company</th>
                                    <th>Name</th>
                                    <th>Email Address</th>
                                    <th>Phone</th>
                                    <th>City</th>
                                    <th>Country</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @foreach ($suppliers as $supplier)
                                    <tr>
                                        <td class="">
                                            {{ $loop->iteration }}
                                        </td>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->company }}</td>
                                        </a>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->name }}</td>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->email }}</td>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->phone }}</td>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->city }}</td>
                                        <td onClick="showSupplierModal({{ $supplier->id }})" data-toggle="modal"
                                            data-target="#supplierModalView" tabindex="-1">{{ $supplier->country }}</td>
                                        <td class="text-center">
                                            @if ($supplier->status == 0)
                                                <span onclick="getSupplierID({{ $supplier->id }})" data-toggle="modal"
                                                    data-target="#activeModal" class="row_status label label-danger">
                                                    <i class="fa fa-close"></i>&nbsp;{{ 'Deactive' }}
                                                </span>
                                            @elseif ($supplier->status == 1)
                                                <span onclick="getSupplierID({{ $supplier->id }})" data-toggle="modal"
                                                    data-target="#deactiveModal" class="row_status label label-success">
                                                    <i class="fa fa-check"></i>&nbsp;{{ 'Active' }}
                                                </span>
                                            @endif
                                        </td>
                                        <td class="">
                                            <div class="btn-group text-left">
                                                <button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle"
                                                    data-toggle="dropdown">Actions <span class="caret"></span></button>
                                                <ul class="dropdown-menu pull-right" role="menu">
                                                    <li>
                                                        <a href="{{ route('admin.supplier.details', $supplier->id) }}">
                                                            <i class="fa fa-file-text-o"></i>Supplier Details
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a href="" onclick="editSupplier({{ $supplier->id }})"
                                                            data-toggle="modal" data-target="#modalEditSupplier" class="tip"
                                                            data-original-title="Edit Supplier"> <i class="fa fa-edit"> Edit
                                                                Supplier</i></a>
                                                    </li>

                                                    {{-- <li>
                                                        <a href="" onclick="editSupplierPayment({{ $supplier->id }})"
                                                            data-toggle="modal" data-target="#modalEditSupplierPayment"
                                                            class="tip" data-original-title="Supplier payment">
                                                            <i class="fa fa-edit"> Edit Supplier Payment</i>
                                                        </a>
                                                    </li> --}}


                                                    <li>
                                                        <a href="#" onclick="editSupplierPayment({{ $supplier->id }})"
                                                            data-toggle="modal" data-target="#modalEditSupplierPayment"
                                                            class="tip" data-original-title="Supplier payment">
                                                            <i class="fa fa-edit"></i>Edit Supplier Payment
                                                        </a>
                                                    </li>

                                                    {{-- <li>
                                                        <a class="" href="#"
                                                            onclick="var result = confirm('Are you sure you want to delete this record?'); if(result){ event.preventDefault(); document.getElementById('delete-form-{{ $supplier->id }}').submit();}">
                                                            <i class="fa fa-trash-o"> Supplier Delete</i>
                                                        </a>
                                                        <form method="POST" id="delete-form-{{ $supplier->id }}"
                                                            action="{{ route('admin.suppliers.destroy', [$supplier->id]) }}">
                                                            {{ csrf_field() }}
                                                            <input type="hidden" name="_method" value="DELETE">
                                                        </form>
                                                    </li> --}}

                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $suppliers->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addSupllierModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add SUpplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>
                <form action="{{ route('admin.suppliers.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <!--div class="md-form mb-4">
                                                                                                                                            <label data-error="wrong" data-success="right" for="company">Company</label>
                                                                                                                                            <input type="text" id="company" name="company" class="form-control">
                                                                                                                                        </div-->
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="name">Name/Company</label>
                                    <input type="text" name="name" id="name" class="form-control validate" required>
                                    @error('name')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="email">Email</label>
                                    <input type="email" name="email" id="email" class="form-control validate">
                                    <span id="email_error"></span>
                                    @error('email')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                    <input type="text" name="phone" id="phone" class="form-control validate" required>
                                    <span id="phone_error"></span>
                                    @error('phone')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="vat">VAT Number</label>
                                    <input type="text" name="vat" id="vat" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="gst">GST Number</label>
                                    <input type="text" name="gst" id="gst" class="form-control">
                                </div>

                            </div>
                            <div class="col-md-6">
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="address">Addres</label>
                                    <input type="text" name="address" id="address" class="form-control" required>
                                    @error('address')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="city">City</label>
                                    <input type="text" name="city" id="city" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="state">State</label>
                                    <input type="text" name="state" id="state" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="postal">Postal Code</label>
                                    <input type="text" name="postal" id="postal" class="form-control">
                                </div>
                                <div class="md-form mb-4">
                                    <label data-error="wrong" data-success="right" for="country">Country</label>
                                    <input type="text" name="country" id="country" class="form-control">
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="modal-footer ">
                        <button class="btn btn-primary">Add Supplier</button>
                    </div>
                    {{-- <div class="modal-footer">
                        <input type="submit" name="add_supplier" value="Add Supplier" class="btn btn-primary">
                    </div> --}}
                </form>
            </div>
        </div>
    </div>

    {{-- Start Edit Supplier Modal --}}
    <div class="modal fade" id="modalEditSupplier" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="UpdateSupplierFormModal">

                </div>

            </div>
        </div>
    </div>

    {{-- Start Edit Supplier payment Modal --}}
    <div class="modal fade" id="modalEditSupplierPayment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">

            <div class="modal-content">

                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Edit Supplier Payments</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div id="editPayments">

                </div>

            </div>
        </div>
    </div>

    @if (count($errors) > 0)
        @if (session(['validation_method_fail' => 'store']))
            <script type="text/javascript">
                $(document).ready(function () {
                    $('#addSupllierModalForm').modal('show');
                });
            </script>
        @endif
    @endif

    {{-- End Edit Supplier Modal --}}

    {{-- Start Show Modal --}}
    <div class="modal fade" id="supplierModalView" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <span id="supplier_details_content"></span>
                    <script type="text/javascript">
                        $(document).ready(function () {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Show Modal --}}
    <div class="modal fade" id="deactiveModal" tabindex="-1" role="dialog" aria-labelledby="deactiveModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Deactive</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Deactive --}}
                <form action="{{ route('admin.supplier.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="supplier_id" id="deactive_supplier_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to deactivate the supplier?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="0" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Deactivate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
            </div>
        </div>
    </div>
    <div class="modal fade" id="activeModal" tabindex="-1" role="dialog" aria-labelledby="activeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Active</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Deactive --}}
                <form action="{{ route('admin.supplier.status') }}" method="post">
                    @csrf
                    <input type="hidden" name="supplier_id" id="active_supplier_id" value="">
                    <div class="modal-body">
                        <p>Are you sure to activate the supplier?</p>
                        <div class="form-group">
                            <label class="checkbox" for="status">
                                <input type="checkbox" name="status" value="1" checked> Yes
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Activate" class="btn btn-primary">
                    </div>
                </form>
                {{-- End Deactive --}}
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        //Edit Supplier
        function editSupplier(supId) {
            //console.log(supId);
            $.ajax({
                url: '{{ URL::route('admin.suppliers.edit', 'supId') }}',
                type: 'GET',
                data: {
                    id: supId
                },

            })

                .done(function (data) {

                    // $("#slug").val(data.slug);
                    // $("#show_image").html(
                    //     `<img src="admin/images/brand/${data.image}" width="100" class="img-fluid img-thumbnail">`);

                    $("#UpdateSupplierFormModal").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        //Edit Supplier Payment
        function editSupplierPayment(supplier_id) {
            console.log('Supplier ID:', supplier_id);

            // Correct way to generate the URL
            let url = '{{ route('admin.supplier.edit_payments', ':id') }}';
            url = url.replace(':id', supplier_id);

            $.ajax({
                url: url,
                type: 'GET',
                data: {
                    _token: '{{ csrf_token() }}' // Always include CSRF token
                },
                beforeSend: function () {
                    // Show loading indicator
                    $("#editPayments").html(
                        '<div class="text-center py-4"><i class="fa fa-spinner fa-spin"></i> Loading...</div>'
                    );
                },
                success: function (data) {
                    $("#editPayments").html(data.html);
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", xhr.responseText);
                    $("#editPayments").html('<div class="alert alert-danger">Error loading payments</div>');
                }
            });
        }

        function showSupplierModal(supplierId) {
            //console.log(supplierId);
            $.ajax({
                url: '{{ URL::route('admin.suppliers.show', 'supplierId') }}',
                type: 'GET',
                data: {
                    id: supplierId,

                },

            })

                .done(function (data) {

                    $("#supplier_details_content").html(data.html);
                    // console.log(data);

                })
                .fail(function (jqXHR, ajaxOptions, thrownError) {
                    alert("server not responding....");
                })
        }

        $(document).ready(function () {
            var table = $('#example').DataTable({
                responsive: true
            });
        });
        $("#email").keyup(function () {
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.supplier_email') }}",
                data: {
                    table_name: 'suppliers',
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
            var email = $(this).val();

            $.ajax({
                type: "POST",
                url: "{{ route('admin.check.supplier_email') }}",
                data: {
                    table_name: 'suppliers',
                    colum_name: 'phone',
                    colum_value: email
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

        function getSupplierID(supplierID) {
            // console.log(supplierID);
            $('#deactive_supplier_id').val(supplierID);
            $('#active_supplier_id').val(supplierID);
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


        $("#add_customer").autocomplete({

            minLength: 2,
            source: function (request, response) {
                $.ajax({
                    type: "get",
                    url: '{{ URL::route('admin.supplier.search_people_for_supplier') }}',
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
                $("#customer_id").val(product_id);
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