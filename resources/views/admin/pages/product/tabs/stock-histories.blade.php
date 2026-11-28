@php
    $hasFilters = !empty(request()->start_date) || !empty(request()->end_date) || !empty(request()->warehouse_id) || !empty(request()->reference_type) || !empty(request()->action);
@endphp

<div class="box sales-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-history nb"></i>
            Stock Histories - {{ $data['product']->name }}</h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="javascript:void(0);" class="tip toggle-stock-filter" title="" data-original-title="Toggle Filter">
                        <i class="icon fa fa-filter" style="{{ $hasFilters ? 'color: #3c8dbc; font-weight: bold;' : '' }}"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.stock_history_pdf', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title=""
                        data-original-title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.stock_history_excel', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title=""
                        data-original-title="Download as XLS">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <!-- Collapsible Filter Form -->
                <div id="stock-history-filter-box" style="display: {{ $hasFilters ? 'block' : 'none' }}; margin-bottom: 20px; padding: 15px; background: #f9fbfc; border: 1px solid #dce4ec; border-radius: 4px;">
                    <form id="stock-history-filter-form" action="{{ route('admin.product.tab.load', [$data['product']->id, 'stockHistories']) }}" method="GET">
                        <div class="row">
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Warehouse</label>
                                    <select name="warehouse_id" id="stock_warehouse_id" class="form-control input-sm">
                                        <option value="">All Warehouses</option>
                                        @foreach ($data['warehouses'] as $wh)
                                            <option value="{{ $wh->id }}" {{ request()->warehouse_id == $wh->id ? 'selected' : '' }}>
                                                {{ ucfirst($wh->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Reference Type</label>
                                    <select name="reference_type" id="stock_reference_type" class="form-control input-sm">
                                        <option value="">All Types</option>
                                        <option value="sale" {{ request()->reference_type == 'sale' ? 'selected' : '' }}>Sale</option>
                                        <option value="purchase" {{ request()->reference_type == 'purchase' ? 'selected' : '' }}>Purchase</option>
                                        <option value="transfer" {{ request()->reference_type == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                        <option value="adjustment" {{ request()->reference_type == 'adjustment' ? 'selected' : '' }}>Adjustment</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Action</label>
                                    <select name="action" id="stock_action" class="form-control input-sm">
                                        <option value="">All Actions</option>
                                        <option value="store" {{ request()->action == 'store' ? 'selected' : '' }}>Create</option>
                                        <option value="update" {{ request()->action == 'update' ? 'selected' : '' }}>Update</option>
                                        <option value="delete" {{ request()->action == 'delete' ? 'selected' : '' }}>Delete</option>
                                        <option value="cancel" {{ request()->action == 'cancel' ? 'selected' : '' }}>Cancel</option>
                                        <option value="return" {{ request()->action == 'return' ? 'selected' : '' }}>Return</option>
                                        <option value="departure" {{ request()->action == 'departure' ? 'selected' : '' }}>Departure</option>
                                        <option value="received" {{ request()->action == 'received' ? 'selected' : '' }}>Received</option>
                                        <option value="addition" {{ request()->action == 'addition' ? 'selected' : '' }}>Addition</option>
                                        <option value="subtraction" {{ request()->action == 'subtraction' ? 'selected' : '' }}>Subtraction</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Start Date</label>
                                    <input type="date" name="start_date" id="stock_start_date" value="{{ request()->start_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">End Date</label>
                                    <input type="date" name="end_date" id="stock_end_date" value="{{ request()->end_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-4">
                                <div class="form-group" style="margin-top: 22px; margin-bottom: 10px;">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                                    <button type="button" class="btn btn-default btn-sm" id="stock-history-filter-reset" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'stockHistories']) }}"><i class="fa fa-refresh"></i> Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="alert alert-info alert-dismissible" style="padding: 8px 15px; margin-bottom: 15px; font-size: 12px;">
                        <i class="fa fa-info-circle"></i> Showing filtered stock history results.
                        <a href="javascript:void(0);" id="stock-history-clear-all" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'stockHistories']) }}" style="font-weight: bold; margin-left: 10px; text-decoration: underline;">Clear All Filters</a>
                    </div>
                @endif

                <div class="table-responsive">
                    <div id="SlRData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <table id=""
                            class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="SlRData_info">
                            <thead>
                                <tr role="row">
                                    <th>SL</th>
                                    <th>Date </th>
                                    <th>Reference Id </th>
                                    <th>Reference Type </th>
                                    <th>Action </th>
                                    <th>Customer / Supplier</th>
                                    <th>Biller </th>
                                    <th>SKU </th>
                                    <th>Old Qty </th>
                                    <th>Change Qty</th>
                                    <th>Current Qty </th>
                                    <th>Warehouse</th>
                                </tr>
                            </thead>
                            <tbody role="alert" aria-live="polite" aria-relevant="all">

                                @forelse ($data['histories'] as $history)
                                    <tr>
                                        <td>{{ ($data['histories']->currentPage() - 1) * $data['histories']->perPage() + $loop->iteration }}</td>
                                        <td>{{ $history->created_at ? $history->created_at->format('d-m-Y H:i') : '-' }}</td>
                                        <td>{{ $history->reference_id }}</td>
                                        <td><span class="label label-default">{{ ucfirst($history->reference_type) }}</span></td>
                                        <td>
                                            @if ($history->action == 'store' || $history->action == 'received' || $history->action == 'addition')
                                                <span class="label label-success">{{ $history->action == 'store' ? 'Create' : ucfirst($history->action) }}</span>
                                            @elseif($history->action == 'delete' || $history->action == 'cancel' || $history->action == 'subtraction')
                                                <span class="label label-danger">{{ ucfirst($history->action) }}</span>
                                            @else
                                                <span class="label label-info">{{ ucfirst($history->action) }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (
                                                $history->reference_type != 'purchase' &&
                                                    $history->reference_type != 'transfer' &&
                                                    !$history->purchase &&
                                                    $history->reference_type != 'adjustment')
                                                {{ optional(optional($history->sale)->customer)->name ?? '-' }}
                                            @elseif($history->purchase && $history->purchase->supplier)
                                                {{ $history->purchase->supplier->name ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $history->biller->name ?? '-' }}</td>
                                        <td>{{ $history->sku }}</td>
                                        <td>{{ (float) $history->old_quantity }}</td>
                                        <td>
                                            @php
                                                $qtyDiff = $history->current_quantity - $history->old_quantity;
                                            @endphp
                                            @if ($qtyDiff > 0)
                                                <span style="color: #27ae60; font-weight: bold;">+{{ (float) $history->change_quantity }}</span>
                                            @elseif($qtyDiff < 0)
                                                <span style="color: #c0392b; font-weight: bold;">-{{ (float) $history->change_quantity }}</span>
                                            @else
                                                <span>{{ (float) $history->change_quantity }}</span>
                                            @endif
                                        </td>
                                        <td><b>{{ (float) $history->current_quantity }}</b></td>
                                        <td>{{ $history->warehouse->name ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center" style="padding: 20px; color: #888;">
                                            <i class="fa fa-info-circle fa-2x" style="margin-bottom: 10px; display: block;"></i>
                                            No stock history records found matching the selected criteria.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                        <div style="margin-top: 15px;">
                            {{ $data['histories']->withQueryString()->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
(function() {
    // Toggle filter box
    $(document).off('click', '.toggle-stock-filter').on('click', '.toggle-stock-filter', function(e) {
        e.preventDefault();
        $('#stock-history-filter-box').slideToggle(200);
    });

    // AJAX submit for filter form
    $(document).off('submit', '#stock-history-filter-form').on('submit', '#stock-history-filter-form', function(e) {
        e.preventDefault();
        var formUrl = $(this).attr('action') + '?' + $(this).serialize();
        loadProductTab('#stockHistories', formUrl);
    });

    // Reset button handler
    $(document).off('click', '#stock-history-filter-reset, #stock-history-clear-all').on('click', '#stock-history-filter-reset, #stock-history-clear-all', function(e) {
        e.preventDefault();
        var resetUrl = $(this).data('reset-url');
        loadProductTab('#stockHistories', resetUrl);
    });
})();
</script>
