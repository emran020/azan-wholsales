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
                <li class="active">Payment Out List</li>
                <li class="right_log hidden-xs">
                    Your IP Address ::1 <span class="hidden-sm">( Last login at: 04/11/2021 15:11 )</span>
                </li>
            </ul>
        </div>
    </div>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-folder-open"></i>Resellers Payment out -
                <span
                    style="color: blue;">{{$paymentoutlist->first()->reseller->resellerStores->store_name ?? "Unknown Store"}}</span>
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
                        <a href="javascript:void(0)" onClick="resellerAllPaymentOutDetails({{ $reseller_id }})"
                            data-toggle="modal" data-target="#paymentOutDetailsModal"
                            class="tip" title="" data-original-title="Print Selected / All Payment Outs">
                            <i class="icon fa fa-print"></i>
                        </a>
                    </li>
                    <li class="dropdown">
                        <a data-toggle="dropdown" class="dropdown-toggle" href="#">
                            <i class="icon fa fa-tasks tip" data-placement="left" title="Actions"></i>
                        </a>
                        <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                            <li>
                                <a href="javascript:void(0)" onClick="resellerAllPaymentOutDetails({{ $reseller_id }})"
                                    data-toggle="modal" data-target="#paymentOutDetailsModal">
                                    <i class="fa fa-print"></i> Print All Payment Outs
                                </a>
                            </li>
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
                                    <th class="text-center" style="width: 40px;">
                                        <input type="checkbox" class="skip" id="select_all_paymentouts" title="Select All">
                                    </th>
                                    <th style="min-width:30px; width: 30px; text-align: center;">
                                        SL
                                    </th>
                                    <th>Invoice No</th>
                                    <th>Date</th>
                                    <th class="text-right">Amount</th>
                                    <th>Payment By</th>
                                    <th>Payment Info</th>
                                    <th>Status</th>
                                    <th class="text-center">Files / Actions</th>
                                </tr>
                            </thead>
                            @php
                                $total_paymentout_amount = 0;
                            @endphp
                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @forelse ($paymentoutlist as $paymentouts)
                                    @php
                                        $total_paymentout_amount += (float) $paymentouts->amount;
                                    @endphp
                                    <tr class="paymentout-row" data-paymentout-id="{{ $paymentouts->id }}"
                                        style="cursor: pointer;" title="Click to view selected orders">
                                        <td class="text-center paymentout-action">
                                            <input type="checkbox" class="skip paymentout-row-checkbox paymentout-action" value="{{ $paymentouts->id }}">
                                        </td>
                                        <td class="text-center">
                                            {{ ($paymentoutlist->firstItem() ?? 1) + $loop->index }}
                                        </td>
                                        <td>
                                            {{ $paymentouts->payment_number }}
                                        </td>
                                        <td>{{ $paymentouts->date }}</td>
                                        <td class="text-right">
                                            <a href="javascript:void(0)" class="paymentout-action"
                                                onClick="resellerPaymentOutDetails({{ $paymentouts->id }})"
                                                data-toggle="modal" data-target="#paymentOutDetailsModal"
                                                style="color: blue; cursor: pointer;">
                                                <strong>{{ number_format((float) $paymentouts->amount, 2) }}</strong>
                                            </a>
                                        </td>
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
                                            <div style="line-height: 0.9; margin: -2 px;">
                                                {!! nl2br(e($formattedPaymentInfo)) !!}
                                            </div>

                                        </td>
                                        <td>{{ $paymentouts->status }}</td>
                                        <td class="text-center">
                                            <a href="javascript:void(0)" class="paymentout-action"
                                                onClick="resellerPaymentOutDetails({{ $paymentouts->id }})"
                                                data-toggle="modal" data-target="#paymentOutDetailsModal"
                                                title="Print Preview">
                                                <i class="fa fa-print"></i>
                                            </a>&nbsp;&nbsp;&nbsp;
                                            <a class="paymentout-action"
                                                href="{{ route('admin.reseller_report_xlxs.resellerXLXS', $paymentouts->id) }}"
                                                title="excel download">
                                                <i class="fa fa-file-excel-o"></i>
                                            </a>&nbsp;&nbsp;&nbsp;
                                            <a class="paymentout-action"
                                                href="{{ route('admin.resellers_report_pdf.resellerPDF', $paymentouts->id) }}"
                                                title="pdf download">
                                                <i class="fa fa-file-pdf-o"></i>
                                            </a>
                                        </td>

                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="4" class="text-right">Total :</th>
                                    <th class="text-right">
                                        <a href="javascript:void(0)" onClick="resellerAllPaymentOutDetails({{ $reseller_id }})"
                                            data-toggle="modal" data-target="#paymentOutDetailsModal"
                                            style="color: blue; cursor: pointer;">
                                            <strong>{{ number_format($total_paymentout_amount, 2) }}</strong>
                                        </a>
                                    </th>
                                    <th colspan="3"></th>
                                    <th class="text-center">
                                        @if ($paymentoutlist->count() > 0)
                                            <a href="javascript:void(0)" onClick="resellerAllPaymentOutDetails({{ $reseller_id }})"
                                                data-toggle="modal" data-target="#paymentOutDetailsModal"
                                                title="Print Selected / All Payment Outs">
                                                <i class="fa fa-print"></i>
                                            </a>
                                        @endif
                                    </th>
                                </tr>
                            </tfoot>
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

    <div class="modal fade" id="paymentOutDetailsModal" tabindex="-1" role="dialog"
        aria-labelledby="paymentOutDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content" id="paymentOutDetailsContent"></div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).on('change', '#select_all_paymentouts', function () {
            $('.paymentout-row-checkbox').prop('checked', $(this).is(':checked'));
        });

        $(document).on('change', '.paymentout-row-checkbox', function () {
            var totalCheckboxes = $('.paymentout-row-checkbox').length;
            var checkedCheckboxes = $('.paymentout-row-checkbox:checked').length;
            $('#select_all_paymentouts').prop('checked', totalCheckboxes > 0 && totalCheckboxes === checkedCheckboxes);
        });

        function showPaymentOutModalLoading() {
            $('#paymentOutDetailsContent').html(
                '<div class="modal-body text-center" style="padding: 40px;">' +
                '<i class="fa fa-spinner fa-spin fa-3x"></i>' +
                '<p style="margin-top: 15px;">Loading selected orders...</p>' +
                '</div>'
            );
        }

        function showPaymentOutModalError() {
            $('#paymentOutDetailsContent').html(
                '<div class="modal-header">' +
                '<button type="button" class="close" data-dismiss="modal">&times;</button>' +
                '<h4 class="modal-title">Payment Out Details</h4>' +
                '</div>' +
                '<div class="modal-body text-center text-danger">' +
                'Unable to load the selected orders. Please try again.' +
                '</div>'
            );
        }

        function resellerPaymentOutDetails(paymentoutId) {
            var detailsUrl = '{{ route('admin.reseller.paymentout_details', ':id') }}'
                .replace(':id', paymentoutId);

            showPaymentOutModalLoading();

            $.ajax({
                url: detailsUrl,
                type: 'GET',
                success: function (response) {
                    $('#paymentOutDetailsContent').html(response.html);
                },
                error: function () {
                    showPaymentOutModalError();
                }
            });
        }

        function resellerAllPaymentOutDetails(resellerId) {
            var selectedPaymentoutIds = $('.paymentout-row-checkbox:checked').map(function () {
                return $(this).val();
            }).get();

            var detailsUrl = '{{ route('admin.reseller.paymentout_details', ':id') }}'
                .replace(':id', resellerId);

            showPaymentOutModalLoading();

            $.ajax({
                url: detailsUrl,
                type: 'GET',
                data: {
                    all: 1,
                    paymentout_ids: selectedPaymentoutIds
                },
                success: function (response) {
                    $('#paymentOutDetailsContent').html(response.html);
                },
                error: function () {
                    showPaymentOutModalError();
                }
            });
        }

        $(document).on('click', '.paymentout-row', function (event) {
            if ($(event.target).closest('.paymentout-action').length) {
                return;
            }

            var paymentoutId = $(this).data('paymentout-id');
            $('#paymentOutDetailsModal').modal('show');
            resellerPaymentOutDetails(paymentoutId);
        });
    </script>
@endpush
