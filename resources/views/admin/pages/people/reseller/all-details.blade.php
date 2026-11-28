@extends('admin.layouts.master')
@section('title')
    Reseller Details
@endsection

@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="">Home</a></li>
                <li><a href="">Reports</a></li>
                <li><a href="">Reseller Report</a></li>
                <li class="active">{{ $reseller->name }}</li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="alerts-con"></div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 bblue">
                                <h3>{{ number_format(floatval($summary['total_amount']), 2) }}</h3>
                                <p>Net Sales Amount</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 bdarkGreen">
                                <h3>{{ number_format(floatval($summary['total_paid_amount']), 2) }}</h3>
                                <p>Total Payment</p>
                            </div>
                        </div>
                        @php
                            $total_due_val = floatval($summary['total_due_amount'] ?? 0);
                        @endphp
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 {{ $total_due_val < 0 ? 'bblue' : 'borange' }}">
                                <h3>{{ number_format(abs($total_due_val), 2) }}</h3>
                                <p>{{ $total_due_val < 0 ? 'Advance Paid' : 'Due Amount' }}</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 blightBlue">
                                <h3>{{ number_format($summary['total_order']) }}</h3>
                                <p>Total Sales</p>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        @php
                            $azan_profit_val = floatval($summary['azan_profit'] ?? 0);
                            $reseller_profit_val = floatval($summary['reseller_profit'] ?? 0);
                        @endphp
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 {{ $azan_profit_val >= 0 ? 'bmGreen' : 'bred' }}">
                                <h3>{{ number_format($azan_profit_val, 2) }}</h3>
                                <p>Azan Profit</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 {{ $reseller_profit_val >= 0 ? 'bpurple' : 'bred' }}">
                                <h3>{{ number_format($reseller_profit_val, 2) }}</h3>
                                <p>Reseller Profit <strong>(12-08-2026)</strong></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 borange">
                                <h3>{{ number_format($summary['total_return']) }}</h3>
                                <p>Total Returns</p>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="small-box padding1010 bred">
                                <h3>{{ number_format(floatval($summary['total_return_amount'] ?? 0), 2) }}</h3>
                                <p>Total Return Amount</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('admin.alert_message')
        <ul id="myTab" class="nav nav-tabs no-print">
             <li class="{{ $active_tab == 'balance' ? 'active' : '' }}">
                 <a href="#balance-con" data-toggle="tab" class="tab-grey" data-tab="balance">Balance</a>
             </li>
            <li class="{{ $active_tab == 'sales' ? 'active' : '' }}">
                <a href="#sales-con" data-toggle="tab" class="tab-grey" data-tab="sales">Sales</a>
            </li>
            <li class="{{ $active_tab == 'return' ? 'active' : '' }}">
                <a href="#return-con" data-toggle="tab" class="tab-grey" data-tab="return">Return</a>
            </li>
            <li class="{{ $active_tab == 'payments' ? 'active' : '' }}">
                <a href="#payments-con" data-toggle="tab" class="tab-grey" data-tab="payments">Payments</a>
            </li>
            <li class="{{ $active_tab == 'report' ? 'active' : '' }}">
                <a href="#report-con" data-toggle="tab" class="tab-grey" data-tab="report">Report</a>
            </li>
        </ul>

        <div class="tab-content">
            <div id="balance-con" class="tab-pane {{ $active_tab == 'balance' ? 'active' : '' }}">
                @if($active_tab == 'balance')
                    @include('admin.pages.people.reseller.partials._balance_tab')
                @else
                    <div class="text-center" style="padding:40px;">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading balance data...</p>
                    </div>
                @endif
            </div>

            <div id="sales-con" class="tab-pane {{ $active_tab == 'sales' ? 'active' : '' }}">
                @if($active_tab == 'sales')
                    @include('admin.pages.people.reseller.partials._sales_tab')
                @else
                    <div class="text-center" style="padding:40px;">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading sales data...</p>
                    </div>
                @endif
            </div>

            <div id="return-con" class="tab-pane {{ $active_tab == 'return' ? 'active' : '' }}">
                @if($active_tab == 'return')
                    @include('admin.pages.people.reseller.partials._return_tab')
                @else
                    <div class="text-center" style="padding:40px;">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading return data...</p>
                    </div>
                @endif
            </div>
            <div id="payments-con" class="tab-pane {{ $active_tab == 'payments' ? 'active' : '' }}">
                @if($active_tab == 'payments')
                    @include('admin.pages.people.reseller.partials._payments_tab')
                @else
                    <div class="text-center" style="padding:40px;">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading payments data...</p>
                    </div>
                @endif
            </div>
            <div id="report-con" class="tab-pane {{ $active_tab == 'report' ? 'active' : '' }}">
                @if($active_tab == 'report')
                    @include('admin.pages.people.reseller.partials._report_tab')
                @else
                    <div class="text-center" style="padding:40px;">
                        <i class="fa fa-spinner fa-spin fa-3x"></i>
                        <p>Loading report data...</p>
                    </div>
                @endif
            </div>
        </div>

        <script type="text/javascript" src="{{ asset('admin/js/html2canvas.min.js') }}"></script>

        <div class="clearfix"></div>

    </div>

    {{-- Start Insert Modal --}}
    <div class="modal fade" id="modalDetails" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <span id="details_content"></span>

            </div>
        </div>
    </div>
    {{-- Start Insert Modal --}}

    {{-- Start Payment Out Details Modal --}}
    <div class="modal fade" id="paymentOutDetailsModal" tabindex="-1" role="dialog"
        aria-labelledby="paymentOutDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document" style="width: 90%; max-width: 1150px;">
            <div class="modal-content" id="paymentOutDetailsContent"></div>
        </div>
    </div>
    {{-- End Payment Out Details Modal --}}

    <div class="modal fade" id="addPaymentForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100 font-weight-bold">Add Payment</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                {{-- Start Add Payment --}}
                <form action="{{ route('admin.sales.payment') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <p>Please fill in the information below. The field labels marked with * are required input fields.
                        </p>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group has-feedback">
                                    <label for="date">Date *</label>
                                    <input type="date" name="date" value="{{ date('Y-m-d') }}"
                                        class="form-control" id="date">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="reference_no">Reference No</label>
                                    <input type="text" name="reference_no" value="" class="form-control"
                                        id="reference_no">
                                </div>
                            </div>
                        </div>
                        <div class="clearfix"></div>
                        <div id="payments">

                            <div class="well well-sm well_1">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-sm-6">
                                            <div class="payment">
                                                <div class="form-group has-feedback">
                                                    <label for="amount">Amount *</label>
                                                    <input name="amount" type="number" id="amount" value=""
                                                        class="form-control" onClick="amount_null()"
                                                        onkeyup="maxValue()">
                                                    <input type="hidden" id="old_due_amount" name="old_due_amount"
                                                        value="">
                                                    <input type="hidden" id="paid_amount" name="paid_amount"
                                                        value="">
                                                    <input type="hidden" id="total_amount" name="total_amount"
                                                        value="">
                                                    <input type="hidden" id="customerId" name="customer_id"
                                                        value="">
                                                    <input type="hidden" id="sId" name="sales_id" value="">
                                                    <input type="hidden" id="from-customer-panel" name="from_customer_panel" value="{{'yes'}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group has-feedback">
                                                <label for="paid_by">Paying by *</label>
                                                <select name="paid_by" id="paid_by" class="form-control"
                                                    onchange="payingBy()">
                                                    <option value="cash">Cash</option>
                                                    <option value="Bkash">Bkash</option>
                                                    <option value="Nagad">Nagad</option>
                                                    <option value="Rocket">Rocket</option>
                                                    <option value="Bank Transfer">Bank Transfer</option>
                                                    <option value="gift_card">Gift Card</option>
                                                    <option value="CC">Credit Card</option>
                                                    <option value="Cheque">Cheque</option>
                                                    <option value="other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                        <span id="credit_card"></span>

                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="clearfix"></div>
                            </div>

                        </div>
                        <div class="form-group">
                            <label for="attachment">Attachment</label>
                            <span class="file-input file-input-new">
                                <div class="input-group ">
                                    <div class="input-group-btn">
                                        <input id="attachment" type="file" data-browse-label="Browse ..."
                                            name="userfile" data-show-upload="false" data-show-preview="false"
                                            class="form-control file">
                                    </div>
                                </div>
                            </span>
                        </div>

                        <div class="form-group">
                            <label for="note">Note</label>
                            <div class="">
                                <textarea name="note" cols="40" rows="10" class="form-control" id="note" dir="ltr"></textarea>
                                <input type="hidden" id="customerlist" name="customerlist" value="yes">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <input type="submit" value="Add Payment" class="btn btn-primary" onclick="this.disabled = true; this.value = 'Saving...'; this.form.submit()">
                    </div>
                </form>
                {{-- End Add Payment --}}
            </div>
        </div>
    </div>
    {{-- End Insert Modal --}}

    {{-- Start Payment Details --}}
    <div class="modal fade" id="payment" tabindex="-1" role="dialog" aria-labelledby="myModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h4 class="modal-title" id="myModalLabel">Payment Details</h4>
                </div>
                <div class="modal-body">

                    <span id="payment_content"></span>


                    <script type="text/javascript">
                        $(document).ready(function() {
                            $('.tip').tooltip();
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
    {{-- End Payment Details --}}
    @push('scripts')
        <script>
            var resellerId = {{ $reseller->id }};
            var tabLoaded = {
                balance: {{ $active_tab == 'balance' ? 'true' : 'false' }},
                sales: {{ $active_tab == 'sales' ? 'true' : 'false' }},
                return: {{ $active_tab == 'return' ? 'true' : 'false' }},
                payments: {{ $active_tab == 'payments' ? 'true' : 'false' }},
                report: {{ $active_tab == 'report' ? 'true' : 'false' }}
            };

            var tabUrls = {
                balance: '{{ route('admin.reseller.tab.balance', $reseller->id) }}',
                sales: '{{ route('admin.reseller.tab.sales', $reseller->id) }}',
                return: '{{ route('admin.reseller.tab.return', $reseller->id) }}',
                payments: '{{ route('admin.reseller.tab.payments', $reseller->id) }}',
                report: '{{ route('admin.reseller.tab.report', $reseller->id) }}'
            };

            function rewritePaginationLinks($container, tabName) {
                var baseUrl = '{{ route("admin.reseller.details", $reseller->id) }}';
                var pageNames = {
                    balance: 'page',
                    sales: 'sales_page',
                    return: 'returns_page',
                    payments: 'payments_page',
                    report: 'report_page'
                };

                $container.find('.pagination a').each(function() {
                    var $link = $(this);
                    var href = $link.attr('href');
                    if (!href) return;

                    var url = new URL(href, window.location.origin);
                    var params = url.searchParams;

                    var paramName = pageNames[tabName];
                    var pageValue = params.get(paramName) || params.get('page') || null;

                    var newUrl = baseUrl + '?active_tab=' + tabName;
                    if (pageValue) {
                        newUrl += '&' + paramName + '=' + pageValue;
                    }

                    params.forEach(function(value, key) {
                        if (key !== paramName && key !== 'page' && key !== 'active_tab') {
                            newUrl += '&' + encodeURIComponent(key) + '=' + encodeURIComponent(value);
                        }
                    });

                    $link.attr('href', newUrl);
                });
            }

            var tabContainers = {
                balance: '#balance-con',
                sales: '#sales-con',
                return: '#return-con',
                payments: '#payments-con',
                report: '#report-con'
            };

            function loadTab(tabName) {
                if (tabLoaded[tabName]) return;

                var $container = $(tabContainers[tabName]);
                $container.html('<div class="text-center" style="padding:40px;"><i class="fa fa-spinner fa-spin fa-3x"></i><p>Loading ' + tabName + ' data...</p></div>');

                $.ajax({
                    url: tabUrls[tabName],
                    type: 'GET',
                    data: getActiveFilterParams(tabName),
                    success: function(response) {
                        $container.html(response.html);
                        tabLoaded[tabName] = true;
                        rewritePaginationLinks($container, tabName);
                    },
                    error: function() {
                        $container.html('<div class="text-center text-danger" style="padding:40px;"><i class="fa fa-exclamation-triangle fa-3x"></i><p>Failed to load data. Please try again.</p></div>');
                    }
                });
            }

            function getActiveFilterParams(tabName) {
                var params = {};
                if (tabName === 'balance') {
                    var bStartDate = $('input[name="b_start_date"]').val();
                    var bEndDate = $('input[name="b_end_date"]').val();
                    var reportType = $('select[name="report_type"]').val();
                    var showingType = $('select[name="showing_type"]').val();
                    if (bStartDate) params.b_start_date = bStartDate;
                    if (bEndDate) params.b_end_date = bEndDate;
                    if (reportType) params.report_type = reportType;
                    if (showingType) params.showing_type = showingType;
                } else if (tabName === 'sales') {
                    var sWarehouse = $('select[name="s_warehouse_id"]').val();
                    var sStartDate = $('input[name="s_start_date"]').val();
                    var sEndDate = $('input[name="s_end_date"]').val();
                    var salesSearch = $('input[name="sales_search"]').val();
                    var salesPerPage = $('select[name="sales_per_page"]').val();
                    if (sWarehouse) params.s_warehouse_id = sWarehouse;
                    if (sStartDate) params.s_start_date = sStartDate;
                    if (sEndDate) params.s_end_date = sEndDate;
                    if (salesSearch) params.sales_search = salesSearch;
                    if (salesPerPage) params.sales_per_page = salesPerPage;
                } else if (tabName === 'return') {
                    var rWarehouse = $('select[name="r_warehouse_id"]').val();
                    var rStartDate = $('input[name="r_start_date"]').val();
                    var rEndDate = $('input[name="r_end_date"]').val();
                    if (rWarehouse) params.r_warehouse_id = rWarehouse;
                    if (rStartDate) params.r_start_date = rStartDate;
                    if (rEndDate) params.r_end_date = rEndDate;
                } else if (tabName === 'payments') {
                    var pStartDate = $('input[name="p_start_date"]').val();
                    var pEndDate = $('input[name="p_end_date"]').val();
                    if (pStartDate) params.p_start_date = pStartDate;
                    if (pEndDate) params.p_end_date = pEndDate;
                } else if (tabName === 'report') {
                    var stmtWarehouse = $('select[name="stmt_warehouse_id"]').val();
                    var stmtStartDate = $('input[name="stmt_start_date"]').val();
                    var stmtEndDate = $('input[name="stmt_end_date"]').val();
                    if (stmtWarehouse) params.stmt_warehouse_id = stmtWarehouse;
                    if (stmtStartDate) params.stmt_start_date = stmtStartDate;
                    if (stmtEndDate) params.stmt_end_date = stmtEndDate;
                }
                return params;
            }

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                var tabName = $(e.target).data('tab');
                loadTab(tabName);
            });

            function saleDetails(saletId) {
                $("#details_content").html(
                    '<div class="modal-body text-center" style="padding: 40px;">' +
                    '<i class="fa fa-spinner fa-spin fa-3x"></i>' +
                    '<p style="margin-top: 15px;">Loading order details...</p>' +
                    '</div>'
                );
                $.ajax({
                        url: '{{ route('admin.sales.modal', ':ID') }}'.replace(':ID', saletId),
                        type: 'GET',
                        data: {
                            id: saletId
                        },
                    })
                    .done(function(data) {
                        $("#details_content").html(data.html);
                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function paymentOutDetails(paymentoutId) {
                var detailsUrl = '{{ route('admin.reseller.paymentout_details', ':id') }}'.replace(':id', paymentoutId);

                $('#paymentOutDetailsContent').html(
                    '<div class="modal-body text-center" style="padding: 40px;">' +
                    '<i class="fa fa-spinner fa-spin fa-3x"></i>' +
                    '<p style="margin-top: 15px;">Loading payment out details...</p>' +
                    '</div>'
                );
                $('#paymentOutDetailsModal').modal('show');

                $.ajax({
                    url: detailsUrl,
                    type: 'GET',
                    success: function(response) {
                        $('#paymentOutDetailsContent').html(response.html);
                    },
                    error: function() {
                        $('#paymentOutDetailsContent').html(
                            '<div class="modal-header">' +
                            '<button type="button" class="close" data-dismiss="modal">&times;</button>' +
                            '<h4 class="modal-title">Payment Out Details</h4>' +
                            '</div>' +
                            '<div class="modal-body text-center text-danger">' +
                            'Unable to load payment out details. Please try again.' +
                            '</div>'
                        );
                    }
                });
            }

            function addPayment(paymentId) {
                var paid_by = document.getElementById('paid_by').value;
                $.ajax({
                        url: '{{ URL::route('admin.sales.get', 'paymentId') }}',
                        type: 'GET',
                        data: {
                            id: paymentId
                        },
                    })
                    .done(function(data) {
                        $("#amount").val(data.result.due);
                        $("#amount").attr("max", data.result.due);
                        $("#old_due_amount").val(data.result.due);
                        $("#paid_amount").val(data.result.paid);
                        $("#total_amount").val(data.result.grand_total);
                        $("#customerId").val(data.result.customer_id);
                        $("#sId").val(data.result.id);
                        maxValue(data.result.due);
                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function paymentDetails(salesId) {
                $.ajax({
                        url: '{{ URL::route('admin.sales.histroy', 'salesId') }}',
                        type: 'GET',
                        data: {
                            id: salesId
                        },
                    })
                    .done(function(data) {
                        $("#payment_content").html(data.html);
                    })
                    .fail(function(jqXHR, ajaxOptions, thrownError) {
                        alert("server not responding....");
                    })
            }

            function maxValue() {
                const amountInput = document.getElementById('amount');
                const max = parseFloat(amountInput.max);
                const value = parseFloat(amountInput.value);

                if (value > max) {
                    amountInput.value = max;
                    alert("Amount cannot exceed the due amount: " + max);
                }
            }

            $(document).ready(function() {
                var activeTab = '{{ $active_tab }}';
                if (activeTab && activeTab !== 'balance') {
                    $('.nav-tabs a[href="#' + activeTab + '-con"]').tab('show');
                }
            });
        </script>
    @endpush
@endsection
