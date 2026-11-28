@php
    $filters = $data['filters'] ?? [];
    $hasFilters = !empty(array_filter($filters));
@endphp

<div class="box return-table">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star nb"></i>{{ $data['product']->name }}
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
                    <a href="{{ route('admin.product.return_pdf', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title="Download as PDF">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="{{ route('admin.product.return_excel', array_merge(['id' => $data['product']->id], request()->query())) }}" class="tip" title="Download as XLS">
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
                    <form class="ajax-tab-filter-form" data-tab-url="{{ route('admin.product.tab.load', [$data['product']->id, 'return']) }}" method="GET">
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
                                    <button type="button" class="btn btn-default btn-sm tab-filter-reset" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'return']) }}"><i class="fa fa-refresh"></i> Reset</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                @if ($hasFilters)
                    <div class="alert alert-info alert-dismissible" style="padding: 8px 15px; margin-bottom: 15px; font-size: 12px;">
                        <i class="fa fa-info-circle"></i> Showing filtered return results.
                        <a href="javascript:void(0);" class="tab-clear-all" data-reset-url="{{ route('admin.product.tab.load', [$data['product']->id, 'return']) }}" style="font-weight: bold; margin-left: 10px; text-decoration: underline;">Clear All Filters</a>
                    </div>
                @endif

                <div class="table-responsive">
                    <div id="PoRData_wrapper" class="dataTables_wrapper form-inline" role="grid">
                        <table id=""
                            class="table table-bordered table-hover table-striped table-condensed dataTable"
                            aria-describedby="PoRData_info">
                            <thead>
                                <tr role="row">
                                    <th>SL</th>
                                    <th>Date</th>
                                    <th>Order Id</th>
                                    <th>Warehouse</th>
                                    <th>Customer</th>
                                    <th>Quntity</th>
                                    <th>Price</th>
                                    <th>Grand Total</th>
                                </tr>
                            </thead>

                            <tbody role="alert" aria-live="polite" aria-relevant="all">
                                @forelse ($data['return'] as $item)
                                    @if ($item->product_return?->id)
                                        <tr class="">
                                            <td class="text-center">{{ $loop->iteration }}</td>
                                            <td class="text-center"
                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                data-toggle="modal" data-target="#returnModalDetails">
                                                {{ $item->product_return->return_date }}</td>
                                            <td class="text-center">
                                                @php
                                                    $extrastr = $item->product_return->order_id;
                                                    if (
                                                        strlen($item->product_return->order_id) < 6
                                                    ) {
                                                        $extrastr = substr(
                                                            '000000',
                                                            0,
                                                            floor(
                                                                6 -
                                                                    strlen(
                                                                        $item->product_return
                                                                            ->order_id,
                                                                    ),
                                                            ),
                                                        );
                                                    } else {
                                                        $extrastr = substr(
                                                            '0000000',
                                                            0,
                                                            floor(
                                                                7 -
                                                                    strlen(
                                                                        $item->product_return
                                                                            ->order_id,
                                                                    ),
                                                            ),
                                                        );
                                                    }
                                                @endphp

                                                @if ($item->product_return->order_id)
                                                    <a
                                                        href="{{ route('admin.returns.show', $item->product_return->id) }}">
                                                        ORD-{{ date('Ymd', strtotime($item->product_return->return_date)) . '-' . $extrastr . $item->product_return->order_id }}
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="text-center"
                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                data-toggle="modal" data-target="#returnModalDetails">
                                                {{ $item->warehouse ? ucfirst($item->warehouse->name) : '' }}
                                            </td>
                                            <td class="text-center"
                                                onClick="customerView({{ $item->customer_id }})"
                                                class="external" data-toggle="modal"
                                                data-target="#customerModalView" tabindex="-1">
                                                {{ $item->customer ? ucfirst($item->customer->name) : '' }}
                                            </td>
                                            <td class="text-center"
                                                onClick="returnProductDetails({{ $item->product_return->id }})"
                                                data-toggle="modal" data-target="#returnModalDetails">
                                                {{ $item->quantity }}</td>
                                            <td class="text-center">
                                                <div class="text-right"
                                                    onClick="returnProductDetails({{ $item->product_return->id }})"
                                                    data-toggle="modal"
                                                    data-target="#returnModalDetails">
                                                    {{ $item->price }}</div>
                                            </td>
                                            <td class="">
                                                <div class="text-right">{{ $item->total_amount }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">No Data Found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div>
                            {{ $data['return']->withQueryString()->fragment('return')->links() }}
                        </div>
                        <br>
                        <hr />
                        <table class="table table-bordered table-hover table-striped table-condensed">
                            <thead>
                                <tr role="row">
                                    <th>Total Return Quantity</th>
                                    <th>Total Return Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center">{{ $data['return_summary']->total_qty ?? 0 }}
                                    </td>
                                    <td class="text-center">
                                        {{ $data['return_summary']->total_amount ?? 0 }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

