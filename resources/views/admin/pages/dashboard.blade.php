@extends('admin.layouts.master')
@section('title')
    Admin Panel
@endsection
@section('content')
    <div class="row">
        <div class="col-lg-12">
            {{-- Modern Hero Welcome Banner --}}
            <div class="dash-hero">
                <div>
                    <h1 class="dash-hero-title">Welcome back, {{ Auth::user()->name }}</h1>
                    <p class="dash-hero-sub">Overview of your wholesale, retail, inventory, and fulfillment activity.</p>
                </div>
                <div class="dash-hero-meta">
                    <span class="dash-meta-pill">
                        <i class="fa fa-calendar"></i> {{ now()->format('D, d M Y') }}
                    </span>
                    <span class="dash-meta-pill hidden-xs">
                        <i class="fa fa-globe"></i> IP: {{ request()->ip() }}
                    </span>
                    @can('pos-create')
                        <a href="{{ auth()->user()?->warehouse_id == 1 || auth()->user()?->warehouse_id === null ? route('admin.pos.create') : route('admin.pos.old-create') }}"
                            class="dash-hero-cta">
                            <i class="fa fa-th-large"></i> Open POS
                        </a>
                    @endcan
                </div>
            </div>

            @include('admin.alert_message')
            <div class="alerts-con"></div>

            {{-- Modern KPI Cards --}}
            @if ($isSuperAdmin)
                <div class="dash-kpi-grid">
                    <div class="kpi-card kpi-emerald">
                        <div class="kpi-top">
                            <div>
                                <p class="kpi-label">Total Sales</p>
                                <h2 class="kpi-value">
                                    <span class="kpi-currency">BDT</span>{{ number_format($kpi['total_sales'] ?? 0, 2) }}
                                </h2>
                            </div>
                            <span class="kpi-icon"><i class="fa fa-line-chart"></i></span>
                        </div>
                        <div class="kpi-footer">
                            <span>Active orders revenue</span>
                            <a href="{{ route('admin.sales.index') }}">View Sales <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kpi-card kpi-indigo">
                        <div class="kpi-top">
                            <div>
                                <p class="kpi-label">Total Purchases</p>
                                <h2 class="kpi-value">
                                    <span class="kpi-currency">BDT</span>{{ number_format($kpi['total_purchases'] ?? 0, 2) }}
                                </h2>
                            </div>
                            <span class="kpi-icon"><i class="fa fa-shopping-cart"></i></span>
                        </div>
                        <div class="kpi-footer">
                            <span>All supplier purchases</span>
                            <a href="{{ route('admin.purchase.index') }}">View Purchases <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kpi-card kpi-amber">
                        <div class="kpi-top">
                            <div>
                                <p class="kpi-label">Pending Orders</p>
                                <h2 class="kpi-value">{{ number_format($kpi['pending_orders'] ?? 0) }}</h2>
                            </div>
                            <span class="kpi-icon"><i class="fa fa-clock-o"></i></span>
                        </div>
                        <div class="kpi-footer">
                            <span>Awaiting confirmation</span>
                            <a href="{{ route('admin.sales.index') }}">Manage <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>

                    <div class="kpi-card kpi-violet">
                        <div class="kpi-top">
                            <div>
                                <p class="kpi-label">Total Customers</p>
                                <h2 class="kpi-value">{{ number_format($kpi['total_customers'] ?? 0) }}</h2>
                            </div>
                            <span class="kpi-icon"><i class="fa fa-users"></i></span>
                        </div>
                        <div class="kpi-footer">
                            <span>Registered buyers</span>
                            <a href="{{ route('admin.customers.index') }}">Directory <i class="fa fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Overview Analytics Chart --}}
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-bar-chart-o"></i> Sales &amp; Purchase Overview (Last 12 Months)</h2>
                    </div>
                    <div class="box-content">
                        <p class="introtext">
                            Monthly sales volume (columns), purchases trend (spline), and cumulative breakdown (inset pie). Click any legend item to toggle series visibility.
                        </p>
                        <div id="ov-chart" style="width:100%; height:420px;"></div>
                        <p class="dash-chart-note">Tip: Hover over any month for detailed BDT figures or click legend items to filter.</p>
                    </div>
                </div>
            @endif

            {{-- Modern Quick Actions --}}
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa fa-th"></i> Quick Links</h2>
                </div>
                <div class="box-content">
                    <div class="dash-quick-grid">
                        <a class="dash-quick-tile qt-indigo" href="{{ route('admin.products.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-barcode"></i></span>
                            <span class="qt-label">Products</span>
                        </a>
                        <a class="dash-quick-tile qt-emerald" href="{{ route('admin.sales.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-shopping-bag"></i></span>
                            <span class="qt-label">Sales</span>
                        </a>
                        <a class="dash-quick-tile qt-rose" href="{{ route('admin.purchase.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-truck"></i></span>
                            <span class="qt-label">Purchases</span>
                        </a>
                        <a class="dash-quick-tile qt-pink" href="{{ route('admin.transfer.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-exchange"></i></span>
                            <span class="qt-label">Transfers</span>
                        </a>
                        <a class="dash-quick-tile qt-sky" href="{{ route('admin.customers.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-users"></i></span>
                            <span class="qt-label">Customers</span>
                        </a>
                        <a class="dash-quick-tile qt-amber" href="{{ route('admin.suppliers.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-building-o"></i></span>
                            <span class="qt-label">Suppliers</span>
                        </a>
                        <a class="dash-quick-tile qt-teal" href="{{ route('admin.notifications.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-bell-o"></i></span>
                            <span class="qt-label">Notifications</span>
                        </a>
                        <a class="dash-quick-tile qt-violet" href="{{ route('admin.users.index') }}">
                            <span class="dash-quick-icon"><i class="fa fa-user-circle-o"></i></span>
                            <span class="qt-label">Users</span>
                        </a>
                        <a class="dash-quick-tile qt-slate" href="{{ route('admin.system_settings') }}">
                            <span class="dash-quick-icon"><i class="fa fa-cogs"></i></span>
                            <span class="qt-label">Settings</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Latest Activity Tabs --}}
            <div class="box">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-tasks"></i> Latest Activity</h2>
                </div>
                <div class="box-content">
                    <ul id="dbTab" class="nav nav-tabs">
                        <li class="active"><a href="#sales" data-toggle="tab">Sales <span class="dash-tab-count">{{ $sales->count() }}</span></a></li>
                        <li><a href="#purchases" data-toggle="tab">Purchases <span class="dash-tab-count">{{ $purchases->count() }}</span></a></li>
                        <li><a href="#transfers" data-toggle="tab">Transfers <span class="dash-tab-count">{{ $transfers->count() }}</span></a></li>
                        <li><a href="#customers" data-toggle="tab">Customers <span class="dash-tab-count">{{ $customers->count() }}</span></a></li>
                        <li><a href="#suppliers" data-toggle="tab">Suppliers <span class="dash-tab-count">{{ $suppliers->count() }}</span></a></li>
                    </ul>

                    <div class="tab-content">
                        {{-- Sales Tab --}}
                        <div id="sales" class="tab-pane fade in active">
                            <div class="table-responsive">
                                <table id="sales-tbl" class="table table-bordered table-hover table-striped" style="margin-bottom: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width:40px !important;">#</th>
                                            <th>Date</th>
                                            <th>Order No</th>
                                            <th>Customer</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Payment</th>
                                            <th>Paid</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sales as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center">{{ $item->order_date }}</td>
                                                <td class="text-center">
                                                    <span class="dash-code-pill">ORD-{{ date('Ymd', strtotime($item->order_date)) }}-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                </td>
                                                <td><strong>{{ $item->name ?: ($item->customer?->name ?? '—') }}</strong></td>
                                                <td class="text-center">
                                                    @if ($item->order_status == 0)
                                                        <span class="row_status label label-danger">Canceled</span>
                                                    @elseif ($item->order_status == 1)
                                                        <span class="row_status label label-info">Pending</span>
                                                    @elseif ($item->order_status == 2)
                                                        <span class="row_status label label-info">Confirm</span>
                                                    @elseif ($item->order_status == 3)
                                                        <span class="row_status label label-warning">Hold</span>
                                                    @elseif ($item->order_status == 4)
                                                        <span class="row_status label label-info">Shipped</span>
                                                    @elseif ($item->order_status == 5)
                                                        <span class="row_status label label-success">Delivered</span>
                                                    @elseif ($item->order_status == 6)
                                                        <span class="row_status label label-warning">Partial-Delivered</span>
                                                    @endif
                                                </td>
                                                <td class="text-right"><strong>{{ number_format($item->grand_total, 2) }}</strong></td>
                                                <td class="text-center">
                                                    @if ($item->payment_status == 2)
                                                        <span class="payment_status label label-warning">Partial</span>
                                                    @elseif ($item->payment_status == 0)
                                                        <span class="payment_status label label-danger">Due</span>
                                                    @elseif ($item->payment_status == 1)
                                                        <span class="payment_status label label-success">Paid</span>
                                                    @endif
                                                </td>
                                                <td class="text-right"><strong>{{ number_format($item->paid, 2) }}</strong></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center" style="padding: 24px !important; color: #64748b;">No recent sales found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Purchases Tab --}}
                        <div id="purchases" class="tab-pane fade">
                            <div class="table-responsive">
                                <table id="purchases-tbl" class="table table-bordered table-hover table-striped" style="margin-bottom: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width:40px !important;">#</th>
                                            <th>Date</th>
                                            <th>Purchase No</th>
                                            <th>Supplier</th>
                                            <th>Status</th>
                                            <th>Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($purchases as $item)
                                            <tr class="purchase_link">
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center">{{ $item->purchase_date }}</td>
                                                <td class="text-center">
                                                    <span class="dash-code-pill">PRS-{{ date('Ymd', strtotime($item->purchase_date ?? $item->created_at)) }}-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                </td>
                                                <td><strong>{{ $item->supplier?->name ?? '—' }}</strong></td>
                                                <td class="text-center">
                                                    @if ($item->status == '0')
                                                        <span class="label label-danger">Canceled</span>
                                                    @elseif ($item->status == '1')
                                                        <span class="label label-info">Pending</span>
                                                    @elseif ($item->status == '2')
                                                        <span class="label label-warning">Partial</span>
                                                    @elseif ($item->status == '3')
                                                        <span class="label label-success">Received</span>
                                                    @endif
                                                </td>
                                                <td class="text-right"><strong>{{ number_format($item->total_amount, 2) }}</strong></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center" style="padding: 24px !important; color: #64748b;">No recent purchases found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Transfers Tab --}}
                        <div id="transfers" class="tab-pane fade">
                            <div class="table-responsive">
                                <table id="transfers-tbl" class="table table-bordered table-hover table-striped" style="margin-bottom: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width:40px !important;">#</th>
                                            <th>Date</th>
                                            <th>Transfer No</th>
                                            <th>From</th>
                                            <th>To</th>
                                            <th>Status</th>
                                            <th>Total Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($transfers as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td class="text-center">{{ $item->date }}</td>
                                                <td class="text-center">
                                                    <span class="dash-code-pill">TRF-{{ date('Ymd', strtotime($item->date)) }}-{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</span>
                                                </td>
                                                <td>{{ $item->warehouse ? ucfirst($item->warehouse->name) : '—' }}</td>
                                                <td>{{ $item->toWarehouse ? ucfirst($item->toWarehouse->name) : '—' }}</td>
                                                <td class="text-center">
                                                    @if ($item->transfer_status == '0')
                                                        <span class="label label-danger">Canceled</span>
                                                    @elseif ($item->transfer_status == '1')
                                                        <span class="label label-info">Pending</span>
                                                    @elseif ($item->transfer_status == '2')
                                                        <span class="label label-success">Completed</span>
                                                    @endif
                                                </td>
                                                <td class="text-right"><strong>{{ $item->quantity }}</strong></td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center" style="padding: 24px !important; color: #64748b;">No recent transfers found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Customers Tab --}}
                        <div id="customers" class="tab-pane fade">
                            <div class="table-responsive">
                                <table id="customers-tbl" class="table table-bordered table-hover table-striped" style="margin-bottom: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width:40px !important;">#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($customers as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><strong>{{ $item->name }}</strong></td>
                                                <td>{{ $item->email ?: '—' }}</td>
                                                <td>{{ $item->phone ?: '—' }}</td>
                                                <td>{{ $item->customer_address ? $item->customer_address->address : '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center" style="padding: 24px !important; color: #64748b;">No recent customers found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        {{-- Suppliers Tab --}}
                        <div id="suppliers" class="tab-pane fade">
                            <div class="table-responsive">
                                <table id="suppliers-tbl" class="table table-bordered table-hover table-striped" style="margin-bottom: 0;">
                                    <thead>
                                        <tr>
                                            <th style="width:40px !important;">#</th>
                                            <th>Company</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Address</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($suppliers as $item)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><strong>{{ $item->company ?: '—' }}</strong></td>
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->email ?: '—' }}</td>
                                                <td>{{ $item->phone ?: '—' }}</td>
                                                <td>{{ $item->address ?: '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center" style="padding: 24px !important; color: #64748b;">No recent suppliers found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Best Selling Products Charts --}}
            <div class="row">
                <div class="col-sm-6">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue">
                                <i class="fa-fw fa fa-line-chart"></i>
                                Best Selling ({{ now()->subMonths(1)->format('M Y') }})
                            </h2>
                            <select class="form-control dash-chart-select" name="lmbs" id="lmbs" onchange="lmbsChart()">
                                <option value="">All Warehouses</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ ucfirst($warehouse->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="box-content">
                            <div id="lmbschart" style="width:100%; height:420px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="box">
                        <div class="box-header">
                            <h2 class="blue">
                                <i class="fa-fw fa fa-trophy"></i>
                                Best Selling ({{ now()->format('M Y') }})
                            </h2>
                            <select class="form-control dash-chart-select" name="cmbs" id="cmbs" onchange="cmbsChart()">
                                <option value="">All Warehouses</option>
                                @foreach ($warehouses as $warehouse)
                                    <option value="{{ $warehouse->id }}">{{ ucfirst($warehouse->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="box-content">
                            <div id="cmbschart" style="width:100%; height:420px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="clearfix"></div>
        </div>
    </div>
@endsection
@push('scripts')
    <script type="text/javascript">
        $(document).ready(function () {
            $('.order').click(function () {
                window.location.href = 'admin/orders/view/' + $(this).attr('id') + '#comments';
            });
            $('.invoice').click(function () {
                window.location.href = 'admin/orders/view/' + $(this).attr('id');
            });
            $('.quote').click(function () {
                window.location.href = 'admin/quotes/view/' + $(this).attr('id');
            });
        });
    </script>

    <style type="text/css" media="screen">
        .tooltip-inner {
            max-width: 500px;
        }
    </style>
    <script src="{{ asset('admin') }}/js/hc/highcharts.js"></script>

    <script type="text/javascript">
        var previousMonths = @json($previousMonths);
        var monthlySaleSum = @json($monthlySaleSum);
        const totalSale = monthlySaleSum.reduce((acc, value) => acc + value, 0);
        var monthlyPurchaseSum = @json($monthlyPurchaseSum);
        const totalPurchase = monthlyPurchaseSum.reduce((acc, value) => acc + value, 0);

        $(function () {
            Highcharts.setOptions({
                colors: ['#4f46e5', '#10b981', '#8b5cf6', '#f59e0b', '#0ea5e9', '#ec4899'],
                chart: {
                    style: {
                        fontFamily: "'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif"
                    },
                    backgroundColor: 'transparent'
                }
            });

            if ($('#ov-chart').length) {
                $('#ov-chart').highcharts({
                    chart: {
                        spacingTop: 15
                    },
                    credits: {
                        enabled: false
                    },
                    title: {
                        text: ''
                    },
                    xAxis: {
                        categories: previousMonths,
                        lineColor: '#e2e8f0',
                        tickColor: '#e2e8f0',
                        labels: {
                            style: {
                                color: '#64748b',
                                fontSize: '12px',
                                fontWeight: '500'
                            }
                        }
                    },
                    yAxis: {
                        min: 0,
                        gridLineColor: '#e2e8f0',
                        gridLineDashStyle: 'Dash',
                        title: {
                            text: ''
                        },
                        labels: {
                            style: {
                                color: '#64748b',
                                fontSize: '12px'
                            }
                        }
                    },
                    legend: {
                        itemStyle: {
                            color: '#334155',
                            fontWeight: '600',
                            fontSize: '12.5px'
                        }
                    },
                    plotOptions: {
                        column: {
                            borderRadius: 5,
                            borderWidth: 0
                        }
                    },
                    tooltip: {
                        shared: true,
                        followPointer: true,
                        formatter: function () {
                            if (this.key) {
                                return '<div class="hc-tip" style="background:#0f172a;color:#fff;padding:10px 14px;border-radius:10px;box-shadow:0 8px 20px rgba(15,23,42,.25);">' +
                                    '<div style="font-size:12px;color:#94a3b8;margin-bottom:4px;">' + this.key + '</div>' +
                                    '<strong style="font-size:14px;">' + currencyFormat(this.y) + '</strong> ' +
                                    '<span style="color:#818cf8;font-size:12px;">(' + formatNumber(this.percentage) + '%)</span></div>';
                            } else {
                                var s = '<div class="hc-tip" style="background:#0f172a;color:#fff;padding:10px 14px;border-radius:10px;box-shadow:0 8px 20px rgba(15,23,42,.25);min-width:190px;">' +
                                    '<div style="font-size:13px;font-weight:700;margin-bottom:6px;border-bottom:1px solid rgba(255,255,255,.12);padding-bottom:4px;">' + this.x + '</div>' +
                                    '<table style="width:100%;font-size:12.5px;">';
                                $.each(this.points, function () {
                                    s += '<tr><td style="color:#cbd5e1;padding:2px 10px 2px 0;">' +
                                        this.series.name +
                                        ':</td><td style="color:#ffffff;padding:2px 0;text-align:right;font-weight:700;">' +
                                        currencyFormat(this.y) +
                                        '</td></tr>';
                                });
                                s += '</table></div>';
                                return s;
                            }
                        },
                        useHTML: true,
                        borderWidth: 0,
                        backgroundColor: 'transparent',
                        shadow: false,
                        valueDecimals: site.settings.decimals
                    },
                    series: [
                        {
                            type: 'column',
                            name: 'Sales',
                            color: '#4f46e5',
                            data: monthlySaleSum
                        },
                        {
                            type: 'spline',
                            name: 'Purchases',
                            color: '#10b981',
                            lineWidth: 3,
                            data: monthlyPurchaseSum,
                            marker: {
                                lineWidth: 2,
                                radius: 4,
                                lineColor: '#10b981',
                                fillColor: '#ffffff'
                            }
                        },
                        {
                            type: 'pie',
                            name: 'Total Value',
                            data: [
                                { name: 'Total Sales', y: totalSale, color: '#4f46e5' },
                                { name: 'Total Purchases', y: totalPurchase, color: '#10b981' },
                                { name: 'Net Stock Delta', y: Math.max(0, totalPurchase - totalSale), color: '#f59e0b' }
                            ],
                            center: [72, 46],
                            size: 80,
                            showInLegend: false,
                            dataLabels: {
                                enabled: false
                            }
                        }
                    ]
                });
            }
        });
    </script>

    <script type="text/javascript">
        var previousMonthSale = @json($lastMonthTopSellingProducts);
        var thisMonthSale = @json($thisMonthTopSellingProducts);

        $(function () {
            $('#lmbschart').highcharts({
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                credits: {
                    enabled: false
                },
                xAxis: {
                    type: 'category',
                    lineColor: '#e2e8f0',
                    labels: {
                        rotation: -45,
                        style: {
                            fontSize: '11.5px',
                            color: '#475569'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    gridLineColor: '#e2e8f0',
                    gridLineDashStyle: 'Dash',
                    title: {
                        text: ''
                    },
                    labels: {
                        style: {
                            color: '#64748b'
                        }
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    column: {
                        borderRadius: 5,
                        borderWidth: 0
                    }
                },
                series: [{
                    name: 'Sold',
                    color: '#4f46e5',
                    data: previousMonthSale,
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#0f172a',
                        align: 'right',
                        y: -22,
                        style: {
                            fontSize: '11.5px',
                            fontWeight: '700'
                        }
                    }
                }]
            });

            $('#cmbschart').highcharts({
                chart: {
                    type: 'column'
                },
                title: {
                    text: ''
                },
                credits: {
                    enabled: false
                },
                xAxis: {
                    type: 'category',
                    lineColor: '#e2e8f0',
                    labels: {
                        rotation: -45,
                        style: {
                            fontSize: '11.5px',
                            color: '#475569'
                        }
                    }
                },
                yAxis: {
                    min: 0,
                    gridLineColor: '#e2e8f0',
                    gridLineDashStyle: 'Dash',
                    title: {
                        text: ''
                    },
                    labels: {
                        style: {
                            color: '#64748b'
                        }
                    }
                },
                legend: {
                    enabled: false
                },
                plotOptions: {
                    column: {
                        borderRadius: 5,
                        borderWidth: 0
                    }
                },
                series: [{
                    name: 'Sold',
                    color: '#10b981',
                    data: thisMonthSale,
                    dataLabels: {
                        enabled: true,
                        rotation: -90,
                        color: '#0f172a',
                        align: 'right',
                        y: -22,
                        style: {
                            fontSize: '11.5px',
                            fontWeight: '700'
                        }
                    }
                }]
            });
        });

        function lmbsChart() {
            var warehouse_id = $('#lmbs').val();
            $.ajax({
                url: "{{ route('admin.best_selling_products') }}",
                type: "POST",
                data: {
                    warehouse_id: warehouse_id,
                    type: 'last_month',
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    var chart = $('#lmbschart').highcharts();
                    chart.series[0].setData(response);
                }
            });
        }

        function cmbsChart() {
            var warehouse_id = $('#cmbs').val();
            $.ajax({
                url: "{{ route('admin.best_selling_products') }}",
                type: "POST",
                data: {
                    warehouse_id: warehouse_id,
                    type: 'this_month',
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    var chart = $('#cmbschart').highcharts();
                    chart.series[0].setData(response);
                }
            });
        }
    </script>

    <!-- dashboard chart -->
    <script type="text/javascript" src="{{ asset('admin') }}/js/dashboard_chart/chart.js"></script>
@endpush
@push('select2_scripts')
    <script type="text/javascript" src="{{ asset('admin') }}/js/select2.min.js"></script>
@endpush
