@php
    $filters = $data['filters'] ?? [];
    $hasFilters = !empty(array_filter($filters));
@endphp

<div class="box transfer-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star-o nb"></i>{{ $data['product']->name }}</h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="javascript:void(0);" class="tip toggle-tab-filter {{ $hasFilters ? 'active' : '' }}" title="Toggle Filters">
                        <i class="icon fa fa-filter"></i>
                        @if ($hasFilters)
                            <span class="label label-warning" style="position: absolute; top: 2px; right: 2px; font-size: 9px; padding: 2px 4px; border-radius: 50%;">!</span>
                        @endif
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.tranfer_pdf', array_merge(['id' => $data['product']->id], request()->query())) }}" id="pdf3"
                        class="tip" title="Download as PDF"><i
                            class="icon fa fa-file-pdf-o"></i></a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.tranfer_excel', array_merge(['id' => $data['product']->id], request()->query())) }}" id="xls3"
                        class="tip" title="Download as XLS"><i
                            class="icon fa fa-file-excel-o"></i></a>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <!-- Collapsible Filter Box -->
                <div class="tab-filter-box" style="{{ $hasFilters ? '' : 'display: none;' }} background: #f9fafc; border: 1px solid #e1e4e8; border-radius: 4px; padding: 12px 15px; margin-bottom: 15px;">
                    <form class="ajax-tab-filter-form" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'transfers']) }}" method="GET">
                        <div class="row">
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Warehouse</label>
                                    <select name="warehouse_id" class="form-control input-sm select2" style="width: 100%;">
                                        <option value="">All Warehouses</option>
                                        @foreach ($data['warehouses'] as $wh)
                                            <option value="{{ $wh->id }}" {{ request()->warehouse_id == $wh->id ? 'selected' : '' }}>{{ $wh->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Start Date</label>
                                    <input type="date" name="start_date" value="{{ request()->start_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">End Date</label>
                                    <input type="date" name="end_date" value="{{ request()->end_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-6">
                                <div class="form-group" style="margin-top: 22px; margin-bottom: 10px;">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                                    <button type="button" class="btn btn-default btn-sm tab-filter-reset" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'transfers']) }}"><i class="fa fa-refresh"></i> Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="alert alert-info alert-dismissible" style="padding: 8px 15px; margin-bottom: 15px; font-size: 12px;">
                        <i class="fa fa-info-circle"></i> Showing filtered transfer results.
                        <a href="javascript:void(0);" class="tab-clear-all" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'transfers']) }}" style="font-weight: bold; margin-left: 10px; text-decoration: underline;">Clear All Filters</a>
                    </div>
                @endif

                <div class="table-responsive">
                    <table id=""
                        class="table table-bordered table-hover table-striped table-condensed dataTable"
                        aria-describedby="TrRData_info">
                        <thead>
                            <tr role="row">
                                <th>SL</th>
                                <th>Date</th>
                                <th>Transfer Id</th>
                                <th>Warehouse (From)</th>
                                <th>Warehouse (To)</th>
                                <th>Quantity</th>
                            </tr>
                        </thead>

                        <tbody role="alert" aria-live="polite" aria-relevant="all">
                            @forelse ($data['transfer'] as $item)
                                @if ($item->transfer)
                                    <tr class="" id="">
                                        <td> {{ $loop->iteration }}</td>
                                        <td class="text-center"
                                            onClick="transferDetails({{ $item?->transfer?->id }})"
                                            data-toggle="modal" data-target="#transferModalDetails">
                                            {{ $item?->transfer?->date ?? '' }}</td>
                                        <td class="text-center">
                                            @php
                                                $extrastr = $item?->transfer?->id;
                                                if (strlen($item?->transfer?->id) < 6) {
                                                    $extrastr = substr(
                                                        '000000',
                                                        0,
                                                        floor(6 - strlen($item?->transfer?->id)),
                                                    );
                                                } else {
                                                    $extrastr = substr(
                                                        '0000000',
                                                        0,
                                                        floor(7 - strlen($item?->transfer?->id)),
                                                    );
                                                }
                                            @endphp
                                            <a
                                                href="{{ route('admin.transfer.show', $item?->transfer?->id) }}">
                                                TRF-{{ date('Ymd', strtotime($item?->transfer?->date)) . '-' . $extrastr . $item?->transfer?->id }}</a>
                                        </td>
                                        <td class="text-center"
                                            onClick="transferDetails({{ $item?->transfer?->id }})"
                                            data-toggle="modal" data-target="#transferModalDetails">
                                            {{ $item?->transfer?->warehouse ? ucfirst($item?->transfer?->warehouse?->name) : '' }}
                                        </td>
                                        <td class="text-center"
                                            onClick="transferDetails({{ $item?->transfer?->id }})"
                                            data-toggle="modal" data-target="#transferModalDetails">
                                            {{ $item?->transfer?->toWarehouse ? ucfirst($item?->transfer?->toWarehouse?->name) : '' }}
                                        </td>
                                        <td class="text-center"
                                            onClick="transferDetails({{ $item?->transfer?->id }})"
                                            data-toggle="modal" data-target="#transferModalDetails">
                                            {{ $item?->unit_quantity }}</td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No Data Found</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div>
                        {{ $data['transfer']->withQueryString()->fragment('transfers')->links() }}
                    </div>
                    <br>
                    <hr />
                    <table class="table table-bordered table-hover table-striped table-condensed">
                        <thead>
                            <tr role="row">
                                <th>Transfer from Warehouse</th>
                                <th>Transfer To Warehouse</th>
                                <th>Total Transfer Quantity</th>
                            </tr>
                        </thead>
                        @php
                            $total_transfer_data = 0;
                            $ti = 0;
                        @endphp
                        <tbody>
                            @foreach ($data['transfer_summary'] as $trasnfer_data)
                                <tr>
                                    <td class="text-center">
                                        {{ $trasnfer_data->from_warehouse_name }}</td>
                                    <td class="text-center">{{ $trasnfer_data->to_warehouse_name }}
                                    </td>
                                    <td class="text-center">{{ $trasnfer_data->total_qty }}
                                        @php
                                            $total_transfer_data =
                                                $total_transfer_data + $trasnfer_data->total_qty;
                                        @endphp
                                    </td>
                                </tr>
                                @php $ti++; @endphp
                            @endforeach
                            @if ($ti == 0)
                                <tr>
                                    <td class="text-center" colspan="3">No transfer Found</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="2" class="text-right"><b>Total Quantity Transfer</b>
                                </td>
                                <td class="text-center"><b>{{ $total_transfer_data }}</b></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

