@php
    $filters = $data['filters'] ?? [];
    $hasFilters = !empty(array_filter($filters));
@endphp

<div class="box quotion-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-heart-o nb"></i>{{ $data['product']->name }}
        </h2>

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
                    <a href="{{ route('admin.product.quatation_pdf', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip"
                        title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.quatation_excel', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip"
                        title="Download as XLS">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <!-- Collapsible Filter Box -->
                <div class="tab-filter-box" style="{{ $hasFilters ? '' : 'display: none;' }} background: #f9fafc; border: 1px solid #e1e4e8; border-radius: 4px; padding: 12px 15px; margin-bottom: 15px;">
                    <form class="ajax-tab-filter-form" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'quotes']) }}" method="GET">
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
                                    <button type="button" class="btn btn-default btn-sm tab-filter-reset" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'quotes']) }}"><i class="fa fa-refresh"></i> Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="alert alert-info alert-dismissible" style="padding: 8px 15px; margin-bottom: 15px; font-size: 12px;">
                        <i class="fa fa-info-circle"></i> Showing filtered quotation results.
                        <a href="javascript:void(0);" class="tab-clear-all" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'quotes']) }}" style="font-weight: bold; margin-left: 10px; text-decoration: underline;">Clear All Filters</a>
                    </div>
                @endif

                <div class="table-responsive">
                    <div id="" class="dataTables_wrapper form-inline">
                        <table id=""
                            class="table table-bordered table-hover table-striped table-condensed dataTable">
                            <thead>
                                <tr role="row">
                                    <th>SL</th>
                                    <th> Date </th>
                                    <th> Reference No </th>
                                    <th> Biller </th>
                                    <th> Customer </th>
                                    <th> Product (Qty) </th>
                                    <th> Grand Total </th>
                                    <th> Status </th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($data['quotations'] as $item)
                                    <tr class="odd">
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ $item->quotation->quotation_date }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ ucfirst($item->quotation->reference_no) }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ ucfirst($item->quotation->biller->name ?? '') }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ ucfirst($item->quotation->customer ? $item->quotation->customer->name : '') }}
                                        </td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ $item->quotation->total_qty }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            {{ $item->quotation->grand_total }}</td>
                                        <td class="text-center"
                                            onClick="quotationDetails({{ $item->quotation->id }})"
                                            data-toggle="modal"
                                            data-target="#quatationModalDetails">
                                            @if ($item->quotation->order_status == 1)
                                                <span
                                                    class="row_status label label-info">{{ 'Pending' }}</span>
                                            @elseif($item->quotation->order_status == 2)
                                                <span
                                                    class="row_status label label-seccess">{{ 'Sent' }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No Data Found!!!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div>
                            {{ $data['quotations']->withQueryString()->fragment('quotes')->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

