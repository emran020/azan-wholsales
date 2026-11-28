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
                <li class="active">Invoice Create</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Create Invoice
            </h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <form action="{{ route('admin.reseller.store_invoice', $reseller_id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Please customize the report below</p>
                                    <div id="form">

                                        <input type="hidden" name="reseller_id" id="reseller_id"
                                            value="{{ $reseller_id }}">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="date" id="start_date" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label for="end_date">End Date</label>
                                                    <input type="date" id="end_date" class="form-control"
                                                        value="{{ date('Y-m-d') }}">
                                                </div>
                                            </div>
                                            <div class="col-sm-3">
                                                <label for="">&nbsp;</label>
                                                <div class="controls">
                                                    <div class="btn-group" role="group">
                                                        <button type="button" id="submitFilter"
                                                            class="btn btn-primary btn-sm">Filter</button>
                                                        <button type="button" id="clearFilter"
                                                            class="btn btn-danger btn-sm" style="margin-left: 4px;">Clear</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="clearfix"></div>

                                    <div class="table-responsive">

                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table reports-table "
                                            id="salesReportTable">
                                            <thead>
                                                <tr role="row">
                                                    <th>
                                                        <input type="checkbox" id="select-all" class="skip" />
                                                    </th>
                                                    <th>Date</th>
                                                    <th>Order ID</th>
                                                    <th>Warehouse</th>
                                                    <th>Quantity</th>
                                                    <th>Grand Total</th>
                                                    <th>Paid</th>
                                                    <th>Due</th>
                                                    <th>Payment Status</th>
                                                </tr>
                                            </thead>
                                            @php
                                                $grand_qty = 0;
                                                $total = 0;
                                                $total_paid = 0;
                                                $total_due = 0;
                                                $total_profit = 0;
                                            @endphp

                                            <tbody>

                                                @forelse ($reseller_sales as $item)
                                                    @if ($item->order_status != 0)
                                                        <tr>

                                                            <td class="text-center">
                                                                <input type="checkbox" class="row-checkbox skip"
                                                                    name="order_check_box[{{ $item->id }}]" />
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails"
                                                                name="date">
                                                                {{ $item->order_date }}</td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                $extrastr = $item->id;
                                                                if (strlen($item->id) < 6) {
                                                                    $extrastr = substr('000000', 0, floor(6 - strlen($item->id)));
                                                                } else {
                                                                    $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                            } @endphp
                                                            ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' . $extrastr . $item->id }}
                                                                <input type="hidden" name="order_id[{{ $item->id }}]"
                                                                    value="{{ $item->id }}">
                                                            </td>

                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ ucfirst($item->warehouse->name) }}
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $grand_qty += $item->total_qty;
                                                                @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total += $item->grand_total;
                                                                @endphp
                                                                <strong>{{ $item->grand_total }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_paid += $item->paid;
                                                                @endphp
                                                                <strong>{{ $item->paid }}</strong>
                                                            </td>
                                                            <td class="text-right" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $total_due += $item->due;
                                                                @endphp
                                                                <strong>{{ $item->due }}</strong>
                                                            </td>
                                                            <td class="text-center" class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">

                                                                    @if ($item->payment_status == 2)
                                                                        <span class="label label-warning">
                                                                            {{ 'Partial' }}</span>
                                                                    @elseif($item->payment_status == 0)
                                                                        <span class="label label-danger">
                                                                            {{ 'Due' }}</span>
                                                                    @elseif($item->payment_status == 1)
                                                                        <span class="label label-success">
                                                                            {{ 'Paid' }}</span>
                                                                    @endif

                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="9" class="text-center">No Data Found</td>
                                                    </tr>
                                                @endforelse
													<tr>
														<td colspan="6"></td>
														<td>Delivery Amount:</td>
														<td><input type="number" name="delivery_amount" value=""></td>
														<td></td>
													</tr>

                                            </tbody>
                                            </tfoot>
                                        </table>


                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-info" id="previewInvoiceBtn">Preview</button>
                            <button class="btn btn-primary">Add Invoice</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div class="modal fade" id="previewInvoiceModal" tabindex="-1" role="dialog" aria-labelledby="previewInvoiceModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewInvoiceModalLabel">Invoice Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="previewInvoiceModalBody">
                    <!-- Content will be loaded via AJAX -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script type="text/javascript">
        $(document).ready(function () {
            var initialRows = $('#salesReportTable tbody').html();
            var initialStartDate = $('#start_date').val();
            var initialEndDate = $('#end_date').val();

            function saleDetails(saletId) {
                $.ajax({
                    url: '{{ route("admin.sales.modal", ":ID") }}'.replace(':ID', saletId),
                    type: 'GET',
                    data: { id: saletId }
                }).done(function (data) {
                    $('#details_content').html(data.html);
                }).fail(function () {
                    alert('server not responding....');
                });
            }

            function syncSelectAll() {
                var $checkboxes = $('#salesReportTable tbody .row-checkbox');
                var checkedCount = $checkboxes.filter(':checked').length;

                $('#select-all')
                    .prop('checked', $checkboxes.length > 0 && checkedCount === $checkboxes.length)
                    .prop('indeterminate', checkedCount > 0 && checkedCount < $checkboxes.length);
            }

            $('#select-all').on('change', function () {
                $('#salesReportTable tbody .row-checkbox').prop('checked', this.checked);
                $(this).prop('indeterminate', false);
            });

            $(document).on('change', '#salesReportTable tbody .row-checkbox', syncSelectAll);

            $('#submitFilter').on('click', function () {
                var reseller_id = {{ $reseller_id }};
                var startDate = $('#start_date').val();
                var endDate = $('#end_date').val();

                if (!startDate || !endDate) {
                    alert('Please select both start and end dates.');
                    return;
                }

                $.ajax({
                    url: '{{ route("admin.reseller.invoice_show_date_wise", ":id") }}'.replace(':id', reseller_id),
                    type: 'GET',
                    data: {
                        startDate: startDate,
                        endDate: endDate
                    },
                    success: function (data) {
                        $('#salesReportTable tbody').html(data.html);
                        syncSelectAll();
                    },
                    error: function () {
                        alert('Server not responding...');
                    }
                });
            });

            $('#clearFilter').on('click', function () {
                $('#start_date').val(initialStartDate);
                $('#end_date').val(initialEndDate);
                $('#salesReportTable tbody').html(initialRows);
                $('#select-all').prop({ checked: false, indeterminate: false });
            });

        });
		
		$('#previewInvoiceBtn').on('click', function() {
            var selectedOrders = [];
            document.querySelectorAll('.row-checkbox:checked').forEach(function(checkedBox) {
                let name = checkedBox.getAttribute('name');
                let match = name.match(/\[(\d+)\]/);
                if (match) {
                    selectedOrders.push(match[1]);
                }
            });

            if (selectedOrders.length === 0) {
                alert("Please select at least one order to preview.");
                return;
            }

            $.ajax({
                url: '{{ route('admin.reseller.invoice_preview') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    order_ids: selectedOrders,
                    reseller_id: {{ $reseller_id }}
                },
                success: function(data) {
                    $('#previewInvoiceModalBody').html(data.html);
                    $('#previewInvoiceModal').modal('show');
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    alert("Error loading preview.");
                }
            });
        });
    </script>
@endpush

@push('scripts')
    <!-- Latest jQuery version -->
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
@endpush
