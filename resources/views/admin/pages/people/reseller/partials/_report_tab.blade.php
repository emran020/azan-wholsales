<style>
    .reseller-statement-wrapper {
        background: #ffffff;
        padding: 20px 24px;
        font-family: Arial, Helvetica, sans-serif;
        color: #2b2b2b;
    }

    .reseller-statement-balances {
        margin-bottom: 10px;
        font-size: 14px;
        line-height: 1.65;
        color: #333333;
    }

    .reseller-statement-balances strong {
        font-weight: 700;
        color: #1f1f1f;
    }

    .reseller-statement-table {
        width: 100%;
        border-collapse: collapse;
        background: #ffffff;
        font-size: 13px;
        border: 1px solid #e5e7eb;
    }

    .reseller-statement-table thead tr {
        background-color: #2670b8;
        color: #ffffff;
    }

    .reseller-statement-table thead th {
        background-color: #2670b8 !important;
        color: #ffffff !important;
        font-weight: 700;
        padding: 12px 10px;
        border: 1px solid #488ac7 !important;
        border-top-color: #2670b8 !important;
        border-bottom-color: #1f5f9e !important;
        vertical-align: middle;
        white-space: nowrap;
        text-align: left;
    }

    .reseller-statement-table thead th:first-child {
        border-left-color: #2670b8 !important;
    }

    .reseller-statement-table thead th:last-child {
        border-right-color: #2670b8 !important;
    }

    .reseller-statement-table thead th.text-right {
        text-align: right !important;
    }

    .reseller-statement-table tbody tr {
        background-color: #ffffff;
        transition: background-color 0.15s ease;
    }

    .reseller-statement-table tbody tr:hover {
        background-color: #f8fafd;
    }

    .reseller-statement-table tbody td {
        padding: 10px 10px;
        border: 1px solid #e5e7eb !important;
        color: #333333;
        vertical-align: top;
        line-height: 1.5;
    }

    .reseller-statement-table tbody td.stmt-col-date {
        white-space: nowrap;
        width: 115px;
    }

    .reseller-statement-table tbody td.stmt-col-branch {
        width: 130px;
    }

    .reseller-statement-table tbody td.stmt-col-dest {
        white-space: nowrap;
        width: 110px;
    }

    .reseller-statement-table tbody td.stmt-col-desc {
        min-width: 195px;
    }

    .stmt-adj-wrap {
        margin-top: 3px;
        font-size: 11.5px;
        line-height: 1.4;
        color: #475569;
        white-space: normal;
    }

    .stmt-adj-label {
        font-weight: 600;
        color: #64748b;
    }

    .stmt-adj-link {
        color: #0f766e;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .stmt-adj-link:hover {
        color: #115e59;
        text-decoration: underline;
    }

    .reseller-statement-table tbody td.stmt-col-amount,
    .reseller-statement-table tbody td.stmt-col-balance {
        text-align: right;
        white-space: nowrap;
        width: 120px;
        font-variant-numeric: tabular-nums;
    }

    .stmt-balance-negative {
        color: #dc2626 !important;
        font-weight: 700 !important;
    }

    .stmt-ref-link {
        color: #2670b8;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .stmt-ref-link:hover {
        color: #1a4f85;
        text-decoration: underline;
    }

    @media print {
        .no-print {
            display: none !important;
        }
        .reseller-statement-table thead th {
            background-color: #2670b8 !important;
            color: #ffffff !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .stmt-balance-negative {
            color: #dc2626 !important;
            font-weight: 700 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>

<div class="box statement-report-box">
    <div class="box-header no-print">
        <h2 class="blue"><i class="fa-fw fa fa-file-text-o nb"></i>Reseller Statement Report</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="toggleStatementForm" class="tip" title="Toggle Filter">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_statement_report_pdf.statementPDF', ['id' => $reseller->id] + request()->only(['stmt_warehouse_id', 'stmt_start_date', 'stmt_end_date'])) }}"
                        class="tip stmt-export-pdf" title="Download as PDF" data-original-title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.reseller_statement_report_xlxs.statementXLXS', ['id' => $reseller->id] + request()->only(['stmt_warehouse_id', 'stmt_start_date', 'stmt_end_date'])) }}"
                        class="tip stmt-export-excel" title="Download as Excel" data-original-title="Download as Excel">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" id="statementImageBtn" class="tip" title="Save as Image">
                        <i class="icon fa fa-file-picture-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" onclick="window.print(); return false;" class="tip" title="Print Statement">
                        <i class="icon fa fa-print"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div id="statementFilterFormWrap" class="no-print" style="margin-bottom: 18px;">
                    <form action="{{ route('admin.reseller.details', $reseller->id) }}" method="GET">
                        <input type="hidden" name="active_tab" value="report">
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="form-group">
                                    <label for="stmt_warehouse_id">Branch / Warehouse</label>
                                    <select name="stmt_warehouse_id" class="form-control select input-xs" id="stmt_warehouse_id">
                                        <option value="">All Branches</option>
                                        @foreach ($warehouse ?? [] as $w)
                                            <option value="{{ $w->id }}" {{ request('stmt_warehouse_id') == $w->id ? 'selected' : '' }}>
                                                {{ ucfirst($w->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="stmt_start_date">Start Date</label>
                                    <input type="date" name="stmt_start_date" value="{{ request('stmt_start_date') }}"
                                        class="form-control input-xs" id="stmt_start_date">
                                </div>
                            </div>
                            <div class="col-sm-2">
                                <div class="form-group">
                                    <label for="stmt_end_date">End Date</label>
                                    <input type="date" name="stmt_end_date" value="{{ request('stmt_end_date') }}"
                                        class="form-control input-xs" id="stmt_end_date">
                                </div>
                            </div>
                            <div class="col-sm-5">
                                <div class="form-group" style="margin-top: 24px;">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fa fa-filter"></i> Submit
                                    </button>
                                    <a href="{{ route('admin.reseller.details', ['id' => $reseller->id, 'active_tab' => 'report']) }}"
                                        class="btn btn-default btn-sm">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                    <a href="{{ route('admin.reseller_statement_report_pdf.statementPDF', ['id' => $reseller->id] + request()->only(['stmt_warehouse_id', 'stmt_start_date', 'stmt_end_date'])) }}"
                                        class="btn btn-danger btn-sm stmt-export-pdf" title="Download PDF">
                                        <i class="fa fa-file-pdf-o"></i> PDF
                                    </a>
                                    <a href="{{ route('admin.reseller_statement_report_xlxs.statementXLXS', ['id' => $reseller->id] + request()->only(['stmt_warehouse_id', 'stmt_start_date', 'stmt_end_date'])) }}"
                                        class="btn btn-success btn-sm stmt-export-excel" title="Download Excel">
                                        <i class="fa fa-file-excel-o"></i> Excel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="reseller-statement-wrapper" id="statementPrintableArea">
                    <div class="reseller-statement-balances">
                        <div>
                            Opening Balance :
                            <strong class="{{ ($statement_opening_balance ?? 0) < 0 ? 'stmt-balance-negative' : '' }}">
                                {{ ($statement_opening_balance ?? 0) < 0 ? '-BDT' . number_format(abs($statement_opening_balance), 2) : 'BDT' . number_format($statement_opening_balance ?? 0, 2) }}
                            </strong>
                        </div>
                        <div>
                            Closing Balance :
                            <strong class="{{ ($statement_closing_balance ?? 0) < 0 ? 'stmt-balance-negative' : '' }}">
                                {{ ($statement_closing_balance ?? 0) < 0 ? '-BDT' . number_format(abs($statement_closing_balance), 2) : 'BDT' . number_format($statement_closing_balance ?? 0, 2) }}
                            </strong>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="reseller-statement-table">
                            <thead>
                                <tr>
                                    <th>Value Date</th>
                                    <th>Transaction Date</th>
                                    <th>Branch</th>
                                    <th>Destination</th>
                                    <th>Description</th>
                                    <th class="text-right">Reseller Amount</th>
                                    <th class="text-right">Azan Amount</th>
                                    <th class="text-right">Profit Amount</th>
                                    <th class="text-right">Dr</th>
                                    <th class="text-right">Cr</th>
                                    <th class="text-right">Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($statement_rows ?? [] as $row)
                                    <tr>
                                        <td class="stmt-col-date">{{ $row['value_date'] }}</td>
                                        <td class="stmt-col-date">{{ $row['transaction_date'] }}</td>
                                        <td class="stmt-col-branch">{{ $row['branch'] }}</td>
                                        <td class="stmt-col-dest">{{ $row['destination'] ?? '-' }}</td>
                                        <td class="stmt-col-desc">
                                            @if (!empty($row['order_id']))
                                                <a class="stmt-ref-link"
                                                    onclick="saleDetails({{ $row['order_id'] }})"
                                                    data-toggle="modal"
                                                    data-target="#modalDetails">
                                                    {{ $row['description'] }}
                                                </a>
                                            @elseif (!empty($row['paymentout_id']))
                                                <div>
                                                    <a class="stmt-ref-link"
                                                        onclick="paymentOutDetails({{ $row['paymentout_id'] }})">
                                                        {{ $row['description'] }}
                                                    </a>
                                                </div>
                                                @if (!empty($row['adjusted_orders']))
                                                    <div class="stmt-adj-wrap">
                                                        <span class="stmt-adj-label">Adjusted:</span>
                                                        @foreach ($row['adjusted_orders'] as $adj)
                                                            @if (!empty($adj['order_id']))
                                                                <a class="stmt-adj-link"
                                                                    onclick="saleDetails({{ $adj['order_id'] }})"
                                                                    data-toggle="modal"
                                                                    data-target="#modalDetails">{{ $adj['ref'] }}</a>{{ !$loop->last ? ', ' : '' }}
                                                            @else
                                                                <span>{{ $adj['ref'] }}</span>{{ !$loop->last ? ', ' : '' }}
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                @endif
                                            @else
                                                {{ $row['description'] }}
                                            @endif
                                        </td>
                                        <td class="stmt-col-amount">
                                            @if (!is_null($row['reseller_amount'] ?? null))
                                                BDT{{ number_format($row['reseller_amount'], 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="stmt-col-amount">
                                            @if (!is_null($row['azan_amount'] ?? null))
                                                BDT{{ number_format($row['azan_amount'], 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="stmt-col-amount {{ !is_null($row['profit_amount'] ?? null) && $row['profit_amount'] < 0 ? 'stmt-balance-negative' : '' }}">
                                            @if (!is_null($row['profit_amount'] ?? null))
                                                @if ($row['profit_amount'] < 0)
                                                    -BDT{{ number_format(abs($row['profit_amount']), 2) }}
                                                @else
                                                    BDT{{ number_format($row['profit_amount'], 2) }}
                                                @endif
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="stmt-col-amount">
                                            @if (!is_null($row['dr_amount'] ?? null))
                                                BDT{{ number_format($row['dr_amount'], 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="stmt-col-amount">
                                            @if (!is_null($row['cr_amount'] ?? null))
                                                BDT{{ number_format($row['cr_amount'], 2) }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="stmt-col-balance {{ $row['balance'] < 0 ? 'stmt-balance-negative' : '' }}">
                                            @if ($row['balance'] < 0)
                                                -BDT{{ number_format(abs($row['balance']), 2) }}
                                            @else
                                                BDT{{ number_format($row['balance'], 2) }}
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="text-center" style="padding: 24px; color: #777;">
                                            No statement transactions found for the selected criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var basePdfUrl = @json(route('admin.reseller_statement_report_pdf.statementPDF', ['id' => $reseller->id]));
        var baseExcelUrl = @json(route('admin.reseller_statement_report_xlxs.statementXLXS', ['id' => $reseller->id]));

        function buildStatementExportUrl(baseUrl) {
            var params = {};
            var warehouseId = $('#stmt_warehouse_id').val();
            var startDate = $('#stmt_start_date').val();
            var endDate = $('#stmt_end_date').val();

            if (warehouseId) params.stmt_warehouse_id = warehouseId;
            if (startDate) params.stmt_start_date = startDate;
            if (endDate) params.stmt_end_date = endDate;

            var qs = $.param(params);
            return qs ? (baseUrl + '?' + qs) : baseUrl;
        }

        $('.stmt-export-pdf').off('click').on('click', function(e) {
            e.preventDefault();
            window.location.href = buildStatementExportUrl(basePdfUrl);
        });

        $('.stmt-export-excel').off('click').on('click', function(e) {
            e.preventDefault();
            window.location.href = buildStatementExportUrl(baseExcelUrl);
        });

        $('#toggleStatementForm').off('click').on('click', function(e) {
            e.preventDefault();
            $('#statementFilterFormWrap').slideToggle();
        });

        $('#statementImageBtn').off('click').on('click', function(e) {
            e.preventDefault();
            html2canvas(document.getElementById('statementPrintableArea'), {
                onrendered: function(canvas) {
                    var a = document.createElement('a');
                    a.href = canvas.toDataURL("image/jpeg").replace("image/jpeg", "image/octet-stream");
                    a.download = 'reseller-statement-report.jpg';
                    a.click();
                }
            });
        });
    });
</script>

