@extends('admin.layouts.master')
@section('title')
    Edit Invoice
@endsection
@section('content')
    <div class="row">
        <div class="col-sm-12 col-md-12">
            <ul class="breadcrumb">
                <li><a href="#">Home</a></li>
                <li><a href="{{ route('admin.reseller.invoice_list', $reseller_id) }}">Invoices</a></li>
                <li class="active">Edit Invoice #{{ $invoice->id }}</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>

    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Edit Invoice #{{ $invoice->id }}
                @if ($invoice->reseller)
                    — {{ $invoice->reseller->name }}
                @endif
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
        </div>

        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">

                    @include('admin.alert_message')

                    <form action="{{ route('admin.reseller.update_invoice', $invoice->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="reseller_id" id="reseller_id" value="{{ $reseller_id }}">

                        <div class="box-content">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p class="introtext">Modify the orders included in this invoice, then click <strong>Update Invoice</strong>.</p>

                                    <div id="form">
                                        <div class="row">
                                            <div class="col-sm-3">
                                                <div class="form-group">
                                                    <label for="start_date">Start Date</label>
                                                    <input type="date" id="start_date" class="form-control">
                                                    <input type="hidden" id="reseller_invoice_id" value="{{ $invoice->id }}"/>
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
                                                    <button type="button" id="submitFilter"
                                                        class="btn btn-primary btn-block">Filter</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="clearfix"></div>

                                    <div class="table-responsive">
                                        <table
                                            class="table table-bordered table-hover table-striped table-condensed reports-table"
                                            id="salesReportTable">
                                            <thead>
                                                <tr role="row">
                                                    <th>
                                                        <input type="checkbox" id="select-all" />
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
                                                $grand_qty   = 0;
                                                $total       = 0;
                                                $total_paid  = 0;
                                                $total_due   = 0;
                                            @endphp
                                            <tbody id="salesTableBody">
                                                @forelse ($reseller_sales as $item)
                                                    @if ($item->order_status != 0)
                                                        @php
                                                            $isChecked = in_array($item->id, $selected_ids);
                                                        @endphp
                                                        <tr>
                                                            <td class="text-center">
                                                                <input type="checkbox"
                                                                    class="row-checkbox"
                                                                    name="order_check_box[{{ $item->id }}]"
                                                                    {{ $isChecked ? 'checked' : '' }} />
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails"
                                                                name="date">
                                                                {{ $item->order_date }}
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php
                                                                    $extrastr = $item->id;
                                                                    if (strlen($item->id) < 7) {
                                                                        $extrastr = substr('0000000', 0, floor(7 - strlen($item->id)));
                                                                    }
                                                                @endphp
                                                                ORD-{{ date('Ymd', strtotime($item->order_date)) . '-' .$extrastr.$item->id }}
                                                                <input type="hidden" name="order_id[{{ $item->id }}]"
                                                                    value="{{ $item->id }}">
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                {{ ucfirst($item->warehouse->name) }}
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php $grand_qty += $item->total_qty; @endphp
                                                                <strong>{{ $item->total_qty }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php $total += $item->grand_total; @endphp
                                                                <strong>{{ $item->grand_total }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php $total_paid += $item->paid; @endphp
                                                                <strong>{{ $item->paid }}</strong>
                                                            </td>
                                                            <td class="text-right"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                @php $total_due += $item->due; @endphp
                                                                <strong>{{ $item->due }}</strong>
                                                            </td>
                                                            <td class="text-center"
                                                                onClick="saleDetails({{ $item->id }})"
                                                                data-toggle="modal" data-target="#modalDetails">
                                                                <div class="text-center">
                                                                    @if ($item->payment_status == 2)
                                                                        <span class="label label-warning">Partial</span>
                                                                    @elseif($item->payment_status == 0)
                                                                        <span class="label label-danger">Due</span>
                                                                    @elseif($item->payment_status == 1)
                                                                        <span class="label label-success">Paid</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @empty
                                                    <tr>
                                                        <td colspan="9" class="text-center">No orders found for this reseller.</td>
                                                    </tr>
                                                @endforelse

                                                {{-- Delivery Amount Row --}}
                                                <tr>
                                                    <td colspan="6"></td>
                                                    <td><strong>Delivery Amount:</strong></td>
                                                    <td>
                                                        <input type="number" name="delivery_amount"
                                                            class="form-control input-sm"
                                                            value="{{ $invoice->delivery_amount ?? '' }}"
                                                            placeholder="0">
                                                    </td>
                                                    <td></td>
                                                </tr>

                                                {{-- Totals Row --}}
                                                <tr class="active">
                                                    <td colspan="4" class="text-right"><strong>Totals:</strong></td>
                                                    <td class="text-right"><strong>{{ number_format($grand_qty, 2) }}</strong></td>
                                                    <td class="text-right"><strong>{{ number_format($total, 2) }}</strong></td>
                                                    <td class="text-right"><strong>{{ number_format($total_paid, 2) }}</strong></td>
                                                    <td class="text-right"><strong>{{ number_format($total_due, 2) }}</strong></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <a href="{{ route('admin.reseller.invoice_list', $reseller_id) }}"
                                class="btn btn-default">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa fa-save"></i> Update Invoice
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('scripts')
    <script type="text/javascript">

        // ── Select All checkbox ──────────────────────────────────────────────────
        document.getElementById('select-all').addEventListener('change', function () {
            document.querySelectorAll('.row-checkbox').forEach(function (cb) {
                cb.checked = document.getElementById('select-all').checked;
            });
        });

        // Sync select-all state when individual boxes change
        document.querySelectorAll('.row-checkbox').forEach(function (cb) {
            cb.addEventListener('change', function () {
                var all = document.querySelectorAll('.row-checkbox');
                var checked = document.querySelectorAll('.row-checkbox:checked');
                document.getElementById('select-all').checked = (all.length === checked.length);
            });
        });

        // ── Date filter (AJAX) ──────────────────────────────────────────────────
        function formatDateToYMD(date) {
            var year  = date.getFullYear();
            var month = String(date.getMonth() + 1).padStart(2, '0');
            var day   = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        $('#submitFilter').on('click', function () {
            var reseller_id = {{ $reseller_id }};
            var reseller_invoice_id=$('#reseller_invoice_id').val();
            var startDateVal = $('#start_date').val();
            var endDateVal   = $('#end_date').val();

            if (!startDateVal || !endDateVal) {
                alert("Please select both start and end dates.");
                return;
            }

            var formattedStartDate = new Date(startDateVal).toISOString().slice(0, 10);
            var formattedEndDate   = new Date(endDateVal).toISOString().slice(0, 10);

            $.ajax({
                url: '{{ route('admin.reseller.sales_show_date_wise', ':id') }}'.replace(':id', reseller_id),
                type: 'GET',
                data: {
                    'reseller_invoice_id':reseller_invoice_id,
                    'startDate': formattedStartDate,
                    'endDate':   formattedEndDate
                },
                success: function (data) {
                    $('#salesReportTable tbody').html(data.html);
                    // Re-bind checkbox events after table refresh
                    bindCheckboxEvents();
                },
                error: function () {
                    alert("Server not responding...");
                }
            });
        });

        function bindCheckboxEvents() {
            document.querySelectorAll('.row-checkbox').forEach(function (cb) {
                cb.addEventListener('change', function () {
                    var all     = document.querySelectorAll('.row-checkbox');
                    var checked = document.querySelectorAll('.row-checkbox:checked');
                    document.getElementById('select-all').checked = (all.length === checked.length);
                });
            });
        }

    </script>
@endpush
