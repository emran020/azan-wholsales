<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="_token" content="{!! csrf_token() !!}" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>satronga.com - @yield('title')</title>
    <link rel="shortcut icon" href="{{ asset('admin/uploads/logos/satronga-icon.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('admin') }}/styles/theme.css" rel="stylesheet" />
    <link href="{{ asset('admin') }}/styles/style.css" rel="stylesheet" />
    <link href="{{ asset('admin') }}/assets/custom/custom.css" rel="stylesheet" />
    <link href="{{ asset('admin') }}/assets/custom/modern-theme.css?v={{ filemtime(public_path('admin/assets/custom/modern-theme.css')) }}" rel="stylesheet" />

    @stack('styles')

    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery-2.0.3.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery-migrate-1.2.1.min.js"></script>
    <!--[if lt IE 9]>
    <script src="js/jquery.js"></script>
    <![endif]-->
    <noscript>
        <style type="text/css">
            #loading {
                display: none;
            }
        </style>
    </noscript>
    <script type="text/javascript">
        $(window).load(function () {
            $("#loading").fadeOut("slow");
        });
    </script>
</head>

<body>
    <noscript>
        <div class="global-site-notice noscript">
            <div class="notice-inner">
                <p><strong>JavaScript seems to be disabled in your browser.</strong><br>You must have JavaScript enabled
                    in
                    your browser to utilize the functionality of this website.</p>
            </div>
        </div>
    </noscript>
    <div id="loading"></div>
    <div id="app_wrapper">


        @include('admin.partials.header')

        <div class="container" id="container">
            <div class="row" id="main-con">
                <div class="sidebar-con" id="sidebar-left">
                    @include('admin.partials.sidebar')
                </div>
                <div class="content-con" id="content-wrapper">
                    <div id="content">
                        @yield('content')
                        {{-- @include('') --}}
                    </div>
                </div>
            </div>
        </div>

        {{-- Start Insert Modal --}}
        <div class="modal fade" id="modalmenuCustomerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Customer</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="mx-6 modal-body">
                        <p>Please update the information below. The field labels marked with * are required input
                            fields.</p>
                    </div>
                    <form action="{{ route('admin.customers.store') }}" method="POST" enctype="multipart/form-data"
                        id="saleCuatomerForm">
                        @csrf

                        <div class="mx-3 modal-body ">
                            <div class="row">
                                <div class="col-md-6">

                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="name">Name</label>
                                        <input type="text" name="name" id="name" class="form-control validate">
                                        @error('name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                        <input type="email" name="email" id="email" class="form-control validate">
                                        <span id="email_error"></span>
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="phone_menu">Phone *</label>
                                        <input type="text" name="phone" minlength="11" maxlength="11" id="phone_menu"
                                            class="form-control validate">
                                        <span id="phone_error"></span>
                                        @error('phone')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="password">Password</label>
                                        <input type="password" name="password" id="password"
                                            class="form-control validate" value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="address">Address</label>
                                        <input type="text" name="address" id="address" Class="form-control validate">
                                        @error('address')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="district_id_memu">District
                                            *</label>
                                        <select class="form-control validate" name="district_id" id="district_id_memu"
                                            onChange="getAreamenu()">
                                            <option value="">Select District</option>
                                        </select>
                                        @error('district')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-4 md-form">
                                        <label for="state">Area *</label>
                                        <span id="ar">
                                            <select class="form-control" id="area_menu" name="area_id">
                                                <option value="">Select Area</option>
                                            </select>
                                        </span>
                                        <span id="area"></span>
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="">Postal Code</label>
                                        <input type="text" name="postal" id="postal" class="form-control validate">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div>
                            <div class="modal-footer d-flex justify-content-center">
                                <button class="btn btn-primary">Add Customer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Insert Modal --}}
        {{-- Start Reseller Insert Modal --}}
        <div class="modal fade" id="modalmenuResellerADD" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add Reseller</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="mx-6 modal-body">
                        <p>Please update the information below. The field labels marked with * are required input
                            fields.</p>
                    </div>
                    <form action="{{ route('admin.resellers.store') }}" method="POST" enctype="multipart/form-data"
                        id="saleResellerForm">
                        @csrf

                        <div class="mx-3 modal-body ">
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="name">Name</label>
                                <input type="text" name="name" id="name" class="form-control validate" required>
                                @error('name')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="email">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control validate">
                                <span id="email_error"></span>
                                @error('email')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="phone_menu">Phone *</label>
                                <input type="text" name="phone" id="phone_menu" class="form-control validate" required>
                                <span id="phone_error"></span>
                                @error('phone')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="password">Password</label>
                                <input type="password" name="password" id="password" class="form-control validate"
                                    value="">
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="address">Address</label>
                                <input type="text" name="address" id="address" Class="form-control validate" required>
                                @error('address')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="district_id_memu">District
                                    *</label>
                                <select class="form-control validate" name="district_id" id="district_id_memu"
                                    onChange="getAreamenu()" required>
                                    <option value="">Select District</option>
                                </select>
                                @error('district')
                                    <div class="alert alert-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 md-form">
                                <label for="state">Area *</label>
                                <span id="ar">
                                    <select class="form-control" id="area_menu" name="area_id">
                                        <option value="">Select Area</option>
                                    </select>
                                </span>
                                <span id="area"></span>
                            </div>
                            <div class="mb-4 md-form">
                                <label data-error="wrong" data-success="right" for="">Postal Code</label>
                                <input type="text" name="postal" id="postal" class="form-control validate">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <div class="modal-footer d-flex justify-content-center">
                                <button class="btn btn-primary">Add Customer</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Reseller Insert Modal --}}
        {{-- Start Insert Modal --}}
        <div class="modal fade" id="addSuplliermenuModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title w-100 font-weight-bold">Add SUpplier</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="mx-6 modal-body">
                        <p>Please update the information below. The field labels marked with * are required input
                            fields.</p>
                    </div>
                    <form action="{{ route('admin.suppliers.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <!--div class="mb-4 md-form">
                                    <label data-error="wrong" data-success="right" for="company">Company</label>
                                    <input type="text" id="company" name="company" class="form-control">
                                </div-->
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="name">Name/Company</label>
                                        <input type="text" name="name" id="name" class="form-control validate" required>
                                        @error('name')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="email">Email</label>
                                        <input type="email" name="email" id="email" class="form-control validate">
                                        <span id="email_error"></span>
                                        @error('email')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="phone">Phone</label>
                                        <input type="text" name="phone" id="phone" class="form-control validate"
                                            required>
                                        <span id="phone_error"></span>
                                        @error('phone')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="vat">VAT
                                            Number</label>
                                        <input type="text" name="vat" id="vat" class="form-control">
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="gst">GST
                                            Number</label>
                                        <input type="text" name="gst" id="gst" class="form-control">
                                    </div>

                                </div>
                                <div class="col-md-6">
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="address">Addres</label>
                                        <input type="text" name="address" id="address" class="form-control" required>
                                        @error('address')
                                            <div class="alert alert-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="city">City</label>
                                        <input type="text" name="city" id="city" class="form-control">
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="state">State</label>
                                        <input type="text" name="state" id="state" class="form-control">
                                    </div>
                                    <div class="mb-4 md-form">
                                        <label data-error="wrong" data-success="right" for="postal">Postal
                                            Code</label>
                                        <input type="text" name="postal" id="postal" class="form-control">
                                    </div>
                                    <div class="mb-4 md-form">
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
        <script>
            $(document).ready(function () {
                getDistrict_bymenu();
            });

            function getDistrict_bymenu() {

                $.ajax({
                    type: "get",
                    url: "{{ route('admin.people.getallDistrict') }}",
                    data: {

                    },
                    dataType: "json",
                    success: function (response) {
                        var ht = '<option value="">Selecet District</option>';
                        $.each(response.districts, function (key, value) {
                            ht += '<option value="' + value.id + '">' + value.district_name + '</option>';

                        });
                        $('#district_id_memu').html(ht);

                    }
                });
            }

            function getAreamenu() {
                var district_id = $('#district_id_memu').val();
                // console.log(district_id);
                $.ajax({
                    type: "get",
                    url: "{{ route('admin.people.getArea') }}",
                    data: {
                        district_id
                    },
                    dataType: "json",
                    success: function (response) {
                        console.log(response.area);
                        var ht = '<option value="">Select Area</option>';
                        $.each(response.area, function (key, value) {
                            ht += '<option value="' + value.id + '">' + value.name + '</option>';
                        });
                        ht += '';
                        $('#area_menu').html(ht);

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
                        var ht = `<select class="form-control" name="area_id" id="edit_area_id" required>
                    <option value="">Selecet Area</option>`;
                        $.each(response.area, function (key, value) {
                            ht += `<option value="${value.id}">${value.name}</option>`;
                            // console.log(value);
                        });
                        ht += `</select>`;
                        $('#ar_modal').hide();
                        $('#area_modal').html(ht);

                    }
                });
            }
        </script>
        <div class="clearfix"></div>
        @include('admin.partials.footer')
    </div>
    <div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
    </div>
    <div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2"
        aria-hidden="true"></div>
    <div id="modal-loading" style="display: none;">
        <div class="blackbg"></div>
        <div class="loader"></div>
    </div>
    <div id="ajaxCall"><i class="fa fa-spinner fa-pulse"></i></div>

    <!-- dashboard chart -->
    <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/chart.js"></script>

    <script type="text/javascript" src="{{ asset('admin') }}/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery.dataTables.dtFilter.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery-ui.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/bootstrapValidator.min.js"></script>
    @if (!Request::is('admin/people/roles/*/edit') && !Request::is('admin/people/roles/create'))
        <script type="text/javascript" src="{{ asset('admin') }}/js/custom.js"></script>
    @endif
    <script type="text/javascript" src="{{ asset('admin') }}/js/jquery.calculator.min.js"></script>
    @if (Route::is('admin.reviews.index'))
        <script type="text/javascript" src="{{ asset('admin') }}/js/select2.update.min.js"></script>
    @else
        <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
    @endif
    <script type="text/javascript" src="{{ asset('admin') }}/js/core.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/js/perfect-scrollbar.min.js"></script>
    <script type="text/javascript" src="{{ asset('admin') }}/assets/custom/custom.js"></script>


    <!-- unkown js -->
    {{--
    <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/unknown.js" charset="UTF-8"></script>
    --}}

    <script>
        //set input field value null method
        $(document).ready(function () {
            $(".set_null").click(function () {
                $(this).val('');
            });
        });
        $(document).on('submit', '#saleCuatomerForm', function (e) {
            e.preventDefault();
            let form = $(this);
            let url = form.attr('action');
            let formData = new FormData(this);

            // Clear previous errors
            $('.ajax-error').remove();
            $('.form-control').removeClass('is-invalid');

            $.ajax({
                type: "POST",
                url: url,
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        $('#modalmenuCustomerADD, #modalCustomerADD, #modalCustomerEditForm').modal('hide');
                        location.reload();
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (key, value) {
                            // Try to find the field by name
                            let field = form.find('[name="' + key + '"]');
                            if (field.length === 0) {
                                // Fallback for names like 'customer_address.name' if they are sent as nested keys
                                field = form.find('[name="' + key + '"]');
                            }
                            field.addClass('is-invalid');
                            field.after('<div class="ajax-error text-danger" style="font-size: 12px; font-weight: bold;">' + value[0] + '</div>');
                        });
                    }
                }
            });
        });
    </script>

    @stack('scripts')

</body>

</html>