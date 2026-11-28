@extends('admin.layouts.master')
@section('title')
    Coupon List
@endsection
@push('styles')
    <style>
        .coupon-customer-select2.select2-container {
            width: 100% !important;
            display: block !important;
            padding: 0 !important;
            border: none !important;
            height: auto !important;
            background: transparent !important;
        }

        .coupon-customer-select2 .select2-choice {
            height: 38px !important;
            line-height: 34px !important;
            padding: 0 10px !important;
            margin: 0 !important;
            border: 2px solid #dce4ec !important;
            border-radius: 0 !important;
            background: #fff !important;
            color: #2c3e50 !important;
            box-shadow: none !important;
        }

        .coupon-customer-select2 .select2-choice.select2-default {
            color: #95a5a6 !important;
        }

        .coupon-customer-select2.select2-container-active .select2-choice,
        .coupon-customer-select2.select2-dropdown-open .select2-choice {
            border-color: #2c3e50 !important;
            box-shadow: none !important;
        }

        .coupon-customer-select2 .select2-choice .select2-arrow {
            top: 2px !important;
            right: 4px !important;
            height: 30px !important;
            background: transparent !important;
            border-left: none !important;
        }

        .coupon-customer-select2 .select2-choice abbr {
            top: 11px !important;
            right: 26px !important;
        }

        .coupon-customer-drop.select2-drop {
            z-index: 10060 !important;
            border: 1px solid #cbd5e1 !important;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.16) !important;
            background: #fff !important;
        }

        .coupon-customer-drop .select2-search {
            padding: 6px 8px !important;
            background: #f8fafc !important;
            border-bottom: 1px solid #e2e8f0 !important;
        }

        .coupon-customer-drop .select2-search input {
            padding: 6px 26px 6px 8px !important;
            border: 1px solid #cbd5e1 !important;
            font-size: 13px !important;
        }

        .coupon-customer-drop .select2-results {
            max-height: 240px !important;
            margin: 0 !important;
            padding: 4px !important;
        }

        .coupon-customer-drop .select2-results .select2-result-label {
            padding: 6px 10px !important;
            border-radius: 4px;
        }

        .coupon-cust-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .coupon-cust-name {
            font-weight: 600;
            font-size: 13px;
            color: #1e293b;
        }

        .coupon-cust-id {
            font-size: 11px;
            color: #64748b;
            background: #f1f5f9;
            padding: 1px 6px;
            border-radius: 3px;
            flex-shrink: 0;
        }

        .coupon-cust-meta {
            font-size: 11.5px;
            color: #64748b;
            margin-top: 2px;
        }

        .coupon-customer-drop .select2-highlighted .coupon-cust-name,
        .coupon-customer-drop .select2-highlighted .coupon-cust-meta {
            color: #fff !important;
        }

        .coupon-customer-drop .select2-highlighted .coupon-cust-id {
            background: rgba(255, 255, 255, 0.2);
            color: #fff !important;
        }

        .coupon-customer-drop .select2-more-results {
            padding: 8px 10px !important;
            text-align: center;
            font-size: 12px;
            color: #475569;
            background: #f8fafc !important;
            border-top: 1px solid #e2e8f0;
        }
    </style>
@endpush
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="#">Setting</a></li>
                <li class="active">Coupon</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span> </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Coupon List
            </h2>
            <div class="box-icon">
                <ul class="btn-tasks">
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            @can('coupon-create')
                                <li>
                                    <a href="#" data-toggle="modal" data-target="#addCouponModalForm">
                                        <i class="fa fa-plus"></i>Add Coupon </a>
                                </li>
                            @endcan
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
                    @include('admin.alert_message')

                    <div class="row" style="margin-bottom: 15px;">
                        <div class="col-sm-12 col-md-12 text-right">
                            <form action="{{ route('admin.coupon.index') }}" method="GET" class="form-inline" style="display: inline-block;">
                                <div class="form-group" style="position: relative; display: inline-block;">
                                    <input type="text" name="search" class="form-control" placeholder="Search by code, type, or customer..." value="{{ request('search') }}" style="width: 350px; padding-right: 30px;" autocomplete="off">
                                    @if(request('search'))
                                        <a href="{{ route('admin.coupon.index') }}" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #999; text-decoration: none;">&times;</a>
                                    @endif
                                </div>
                                <button type="submit" class="btn btn-primary" style="margin-left: 5px;"><i class="fa fa-search"></i> Search</button>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="examplee" class="table table-bordered table-hover table-striped reports-table">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Web</th>
                                    <th>Customer Name </th>
                                    <th>Coupon Code</th>
                                    <th>Start Date</th>
                                    <th>Expired Date</th>
                                    <th>Coupon Type</th>
                                    <th>Value</th>
                                    <th>Maximum Amount for Use</th>
                                    <th>Max Use</th>
                                    <th>Number of time used</th>
                                    <th>Status</th>
                                    <th style="width:100px;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($coupons as $coupon)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td>
                                            @if($coupon->web_id == 1) Saverspharma.com
                                            @elseif($coupon->web_id == 2) Eurasiasupplies.com
                                            @elseif($coupon->web_id == 3) Azanwholesale.com
                                            @endif
                                        </td>
                                        @if ($coupon->customer)
                                            <td>{{ $coupon->customer->name }}</td>
                                        @else
                                            <td></td>
                                        @endif
                                        <td class="text-center">{{ $coupon->coupon_code }}</td>
                                        <td class="text-center">{{ $coupon->start_date }}</td>
                                        <td class="text-center">{{ $coupon->expired_date }}</td>
                                        <td class="text-center">{{ ucfirst($coupon->coupon_type) }}</td>
                                        <td class="text-center">{{ $coupon->value }}</td>
                                        <td class="text-center">{{ $coupon->max_amount_use }}</td>
                                        <td class="text-center">{{ $coupon->max_use }}</td>
                                        <td class="text-center">{{ $coupon->number_of_time_used }}</td>
                                        <td class="text-center">

                                            @if ($coupon->status == 1)
                                                <strong class="text-success">Active</strong>
                                            @else
                                                <strong class="text-warning">InActive</strong>
                                            @endif

                                        </td>
                                        <td class="">
                                            <div class="text-center">
                                                @if ($coupon->status == 1)
                                                    <a href="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="fa fa-unlock"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="fa fa-lock"></i>
                                                    </a>
                                                @endif
                                                {{-- <span> &nbsp; &nbsp; &nbsp; </span> --}}
                                                <a href="" title="" class="tip" data-original-title="Print Barcodes"><i
                                                        class="fa fa-print"></i>
                                                </a>
                                                @can('coupon-edit')
                                                    <a href="" onclick="editBrandModal({{ $coupon->id }})" data-toggle="modal"
                                                        data-target="#editCouponModalForm" class="tip"
                                                        data-original-title="Edit Category"><i class="fa fa-edit"></i>
                                                    </a>
                                                @endcan
                                                {{-- @can('coupon-delete')
                                                <a class="" href="#" onclick="
                                                        var result = confirm('Are you sure you want to delete this record?');
                                                        if(result){
                                                        event.preventDefault();
                                                        document.getElementById('delete-form-{{ $coupon->id }}').submit();
                                                        }">
                                                    <i class="fa fa-trash-o"></i>
                                                </a>
                                                <form method="POST" id="delete-form-{{ $coupon->id }}"
                                                    action="{{ route('admin.coupon.destroy', [$coupon->id]) }}">
                                                    {{ csrf_field() }}
                                                    <input type="hidden" name="_method" value="DELETE">
                                                </form>
                                                @endcan --}}
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="row">
                            <div class="col-sm-6 col-md-6"></div>
                            <div class="text-right col-sm-6 col-md-6"> {{ $coupons->links() }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="addCouponModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Cuopon</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                <form action="{{ route('admin.coupon.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body mx-3">
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="web_id">Select Web*</label>
                            <select name="web_id" id="web_id" class="form-control validate" required>
                                <option value="" disabled selected>Select Web</option>
                                <option value="1">Saverspharma.com</option>
                                <option value="2">Eurasiasupplies.com</option>
                                <option value="3">Azanwholesale.com</option>
                            </select>
                        </div>
                        <div class="md-form mb-5">
                            <label data-error="wrong" data-success="right" for="add_coupon_customer">Customer</label>
                            <input type="hidden" name="customer" id="add_coupon_customer"
                                class="coupon-customer-input" placeholder="Select Customer">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="cupon_number">Coupon Number</label>
                            <input type="text" name="cupon_number" id="cupon_number"
                                value="{{ strtoupper(Str::random(10)) }}" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="start_date">Start Date</label>
                            <input type="date" name="start_date" id="start_date" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="expired_date">Expired Date</label>
                            <input type="date" name="expired_date" id="expired_date" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="coupon_type">Coupon Type</label>
                            <select name="coupon_type" id="" class="form-control validate">
                                <option value="flate">Flate</option>
                                <option value="percentage">Percentage</option>
                                <option value="freeshipping">Free Shipping</option>
                            </select>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="value">Value</label>
                            <input type="number" min="0" name="value" id="value" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="value">Maximum Amount for Use</label>
                            <input type="number" min="0" name="max_amount_use" id="max_amount_use"
                                class="form-control validate">
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="max_use">Max Use</label>
                            <input type="text" name="max_use" id="max_use" class="form-control validate" required>
                        </div>
                        <div class="md-form mb-4">
                            <label data-error="wrong" data-success="right" for="number_of_time_used">Max of Time of
                                Used</label>
                            <input type="text" name="number_of_time_used" id="number_of_time_used"
                                class="form-control validate" required>
                        </div>
                    </div>
                    <div class="modal-footer d-flex justify-content-center">
                        <button class="btn btn-primary">Add Coupon</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Edit Modal --}}
    <div class="modal fade" id="editCouponModalForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Update Coupon</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body mx-6">
                    <p>Please update the information below. The field labels marked with * are required input fields.</p>
                </div>

                {{-- Start Update Modal --}}
                <div id="UpdateCouponModalForm">
                </div>

                {{-- End Update Modal --}}
            </div>
        </div>
    </div>
    {{-- End Edit Modal --}}
@endsection
@push('scripts')
    <script>
        function escapeCustomerMarkup(str) {
            if (window.Select2 && Select2.util && typeof Select2.util.escapeMarkup === 'function') {
                return Select2.util.escapeMarkup(str || '');
            }
            return $('<div>').text(str || '').html();
        }

        function formatCouponCustomerResult(item) {
            if (!item || !item.id) {
                return escapeCustomerMarkup(item ? item.text : '');
            }

            var name = escapeCustomerMarkup(item.name || item.text || '');
            var details = [];
            if (item.phone) {
                details.push('<i class="fa fa-phone"></i> ' + escapeCustomerMarkup(item.phone));
            }
            if (item.email) {
                details.push('<i class="fa fa-envelope-o"></i> ' + escapeCustomerMarkup(item.email));
            }

            var metaHtml = details.length
                ? '<div class="coupon-cust-meta">' + details.join(' &nbsp;&bull;&nbsp; ') + '</div>'
                : '';

            return '<div class="coupon-cust-item">' +
                '<div class="coupon-cust-top">' +
                    '<span class="coupon-cust-name">' + name + '</span>' +
                    '<span class="coupon-cust-id">#' + escapeCustomerMarkup(String(item.id)) + '</span>' +
                '</div>' +
                metaHtml +
            '</div>';
        }

        function formatCouponCustomerSelection(item) {
            if (!item) {
                return '';
            }
            return escapeCustomerMarkup(item.text || item.name || '');
        }

        function initCouponCustomerSelect2(selector) {
            var $el = $(selector);
            if (!$el.length || !$.fn.select2) {
                return;
            }
            if ($el.data('select2')) {
                $el.select2('destroy');
            }

            $el.select2({
                width: '100%',
                placeholder: 'Select Customer (Search by name, phone, email, or ID)',
                searchInputPlaceholder: 'Type name, phone, email, or ID...',
                allowClear: true,
                minimumInputLength: 0,
                loadMorePadding: 80,
                containerCssClass: 'coupon-customer-select2',
                dropdownCssClass: 'coupon-customer-drop',
                escapeMarkup: function (m) {
                    return m;
                },
                formatResult: formatCouponCustomerResult,
                formatSelection: formatCouponCustomerSelection,
                formatSearching: function () {
                    return 'Searching customers...';
                },
                formatNoMatches: function (term) {
                    return term
                        ? 'No customers found matching "' + escapeCustomerMarkup(term) + '"'
                        : 'No customers found';
                },
                formatLoadMore: function (pageNumber) {
                    return 'Loading more customers (Page ' + pageNumber + ')...';
                },
                ajax: {
                    url: '{{ route('admin.coupon.customer-search') }}',
                    dataType: 'json',
                    quietMillis: 250,
                    data: function (term, page) {
                        return {
                            term: term || '',
                            page: page || 1,
                            per_page: 20
                        };
                    },
                    results: function (data, page) {
                        return {
                            results: data && data.results ? data.results : [],
                            more: Boolean(data && data.more)
                        };
                    }
                },
                initSelection: function (element, callback) {
                    var $input = $(element);
                    var id = $.trim($input.val() || '');
                    var text = $input.attr('data-customer-text') || '';
                    if (id !== '' && text !== '') {
                        callback({
                            id: id,
                            text: text,
                            name: $input.attr('data-customer-name') || text,
                            phone: $input.attr('data-customer-phone') || '',
                            email: $input.attr('data-customer-email') || ''
                        });
                    }
                }
            });
        }

        function editBrandModal(couponId) {
            var $existing = $('#edit_coupon_customer');
            if ($existing.length && $existing.data('select2')) {
                $existing.select2('destroy');
            }
            $("#UpdateCouponModalForm").html('<div class="modal-body text-center" style="padding: 30px;"><i class="fa fa-spinner fa-spin fa-2x text-primary"></i></div>');

            $.ajax({
                url: '{{ URL::route('admin.coupon.edit', 'couponId') }}',
                type: 'GET',
                data: {
                    id: couponId
                }
            })
                .done(function (data) {
                    $("#UpdateCouponModalForm").html(data.html);
                    initCouponCustomerSelect2('#edit_coupon_customer');
                })
                .fail(function () {
                    $("#UpdateCouponModalForm").html('');
                    alert("server not responding....");
                });
        }

        $(document).ready(function () {
            if ($.fn.modal && $.fn.modal.Constructor) {
                $.fn.modal.Constructor.prototype.enforceFocus = function () {};
            }

            initCouponCustomerSelect2('#add_coupon_customer');

            $('#addCouponModalForm, #editCouponModalForm').on('hide.bs.modal', function () {
                $(this).find('.coupon-customer-input').each(function () {
                    if ($(this).data('select2')) {
                        $(this).select2('close');
                    }
                });
            });

            var table = $('#example').DataTable({
                responsive: true
            });
        });
    </script>
@endpush