@php
    $filters = $data['filters'] ?? [];
    $hasFilters = !empty(array_filter($filters));
@endphp

<div class="box sales-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-heart nb"></i>
            {{ $data['product']->name }}</h2>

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
                    <a href="{{ route('admin.product.combo_sales_pdf', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.combo_sales_excel', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title="Download as XLS">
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
                    <form class="ajax-tab-filter-form" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'combo-sales']) }}" method="GET">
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
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Status</label>
                                    <select name="status" class="form-control input-sm">
                                        <option value="">All Statuses</option>
                                        <option value="0" {{ request()->status === '0' ? 'selected' : '' }}>Returned</option>
                                        <option value="1" {{ request()->status === '1' ? 'selected' : '' }}>Pending</option>
                                        <option value="2" {{ request()->status === '2' ? 'selected' : '' }}>Confirm</option>
                                        <option value="3" {{ request()->status === '3' ? 'selected' : '' }}>Hold</option>
                                        <option value="4" {{ request()->status === '4' ? 'selected' : '' }}>Shipped</option>
                                        <option value="5" {{ request()->status === '5' ? 'selected' : '' }}>Delivered</option>
                                        <option value="6" {{ request()->status === '6' ? 'selected' : '' }}>Partial Delivered</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">Start Date</label>
                                    <input type="date" name="start_date" value="{{ request()->start_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-2 col-sm-6">
                                <div class="form-group" style="margin-bottom: 10px;">
                                    <label style="font-size: 11px; margin-bottom: 4px;">End Date</label>
                                    <input type="date" name="end_date" value="{{ request()->end_date }}" class="form-control input-sm">
                                </div>
                            </div>
                            <div class="col-md-3 col-sm-12">
                                <div class="form-group" style="margin-top: 22px; margin-bottom: 10px;">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter</button>
                                    <button type="button" class="btn btn-default btn-sm tab-filter-reset" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'combo-sales']) }}"><i class="fa fa-refresh"></i> Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="alert alert-info alert-dismissible" style="padding: 8px 15px; margin-bottom: 15px; font-size: 12px;">
                        <i class="fa fa-info-circle"></i> Showing filtered combo sales results.
                        <a href="javascript:void(0);" class="tab-clear-all" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'combo-sales']) }}" style="font-weight: bold; margin-left: 10px; text-decoration: underline;">Clear All Filters</a>
                    </div>
                @endif

                <div class="table-responsive">
                    <div id="SlRData_wrapper" class="dataTables_wrapper form-inline"
                        role="grid">
                        <table id=""
                            class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="SlRData_info">
                            <thead>
                                <tr role="row">
                                    <th> SL</th>
                                    <th> Date </th>
                                    <th> Reference No </th>
                                    <th> Biller </th>
                                    <th> Customer </th>
                                    <th> Order Id </th>
                                    <th> Quantity </th>
                                    <th> Price </th>
                                    <th> Grand Total </th>
                                    <th> Status</th>
                                </tr>
                            </thead>

                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @php
                                    $total_combo_orders = 0;
                                @endphp
                                @forelse ($data['ComboSales'] as $item)
                                    @if (isset($item->order->id))
                                        <tr class="" id="">
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center"
                                                onClick="saleDetails({{ $item->order->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ $item->order->order_date }}</td>
                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ $item->order->reference_no }}</td>
                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ $item->order->user ? ucfirst($item->order->user->name) : '' }}
                                            </td>
                                            <td onClick="saleDetails({{ $item->order->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ $item->order->customer ? ucfirst($item->order->customer->name) : '' }}
                                            </td>
                                            <td class="text-center">
                                                @php
                                                    $extrastr = $item->order->id;
                                                    if (strlen($item->order->id) < 6) {
                                                        $extrastr = substr(
                                                            '000000',
                                                            0,
                                                            floor(6 - strlen($item->order->id)),
                                                        );
                                                    } else {
                                                        $extrastr = substr(
                                                            '0000000',
                                                            0,
                                                            floor(7 - strlen($item->order->id)),
                                                        );
                                                    }
                                                @endphp
                                                <a
                                                    href="{{ route('admin.sales.view', $item->order->id) }}">
                                                    ORD-{{ date('Ymd', strtotime($item->order->order_date)) . '-' . $extrastr . $item->order->id }}
                                                </a>
                                            </td>
                                            <td class="text-center"
                                                onClick="saleDetails({{ $item->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ (float) $item->quantity * (float) ($data['combo_products'][$item->product_id]->offer_quantity ?? 1) }}
                                                @php $total_combo_orders+=(float) $item->quantity * (float) ($data['combo_products'][$item->product_id]->offer_quantity ?? 1); @endphp
                                            </td>
                                            <td class="text-center"
                                                onClick="saleDetails({{ $item->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                {{ $item->price }}</td>
                                            <td class=""
                                                onClick="saleDetails({{ $item->id }})"
                                                data-toggle="modal" data-target="#modalDetails">
                                                <div class="text-right">
                                                    {{ $item->order->grand_total }}</div>
                                            </td>
                                            <td>
                                                @if ($item->status == 0)
                                                    <div class="text-center"><span
                                                            class=" label label-danger">Returned</span>
                                                    </div>
                                                @elseif($item->status == 1)
                                                    <div class="text-center"><span
                                                            class=" label label-warning">Pending</span>
                                                    </div>
                                                @elseif($item->status == 2)
                                                    <div class="text-center"><span
                                                            class=" label label-warning">Confirm</span>
                                                    </div>
                                                @elseif($item->status == 3)
                                                    <div class="text-center"><span
                                                            class=" label label-success">Hold</span>
                                                    </div>
                                                @elseif($item->status == 4)
                                                    <div class="text-center"><span
                                                            class=" label label-success">Shipped</span>
                                                    </div>
                                                @elseif($item->status == 5)
                                                    <div class="text-center"><span
                                                            class=" label label-success">Delivered</span>
                                                    </div>
                                                @elseif($item->status == 6)
                                                    <div class="text-center"><span
                                                            class=" label label-success">Partial Delivered</span>
                                                    </div>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center">No Data found</td>
                                    </tr>
                                @endforelse
                                <tr>
                                    <td colspan="6" class="text-right">Total Combo Orders</td>
                                    <td class="text-center">{{ $total_combo_orders }}</td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <div>
                            {{ $data['ComboSales']->withQueryString()->fragment('combo-sales')->links() }}
                        </div>
                        <hr />
                        <table class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr role="row">
                                    <th>Total Combo Sales Quantity</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">{{ ($data['ComboSales_summary']->total_qty ?? 0) }}
                                    </td>
                                    <td class="text-center"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

