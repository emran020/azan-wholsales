<header id="header" class="str-header">
    <div class="str-header-inner">
        {{-- Left Brand Block: Satronga Logo (flush with Midnight Sidebar) --}}
        <a class="str-brand" href="{{ route('admin.dashboard') }}" title="satronga.com Dashboard">
            <img src="{{ asset('admin/uploads/logos/satronga-logo.png') }}" alt="satronga.com" class="str-brand-logo">
            <span class="str-brand-text">
                <span class="str-brand-name">satronga.com</span>
                <span class="str-brand-tag">Wholesale ERP</span>
            </span>
        </a>

        {{-- Right Area: Desktop Actions + Mobile Controls --}}
        <div class="str-header-right">
            {{-- Mobile Only Controls (< 768px) --}}
            <div class="str-mobile-bar">
                @can('pos-create')
                    <a href="{{ auth()->user()?->warehouse_id == 1 || auth()->user()?->warehouse_id === null ? route('admin.pos.create') : route('admin.pos.old-create') }}"
                        class="str-icon-btn str-tone-emerald" title="POS">
                        <i class="fa fa-th-large"></i>
                    </a>
                @endcan
                @can('sales-list')
                    <a href="{{ route('admin.sales.index') }}" class="str-icon-btn str-tone-indigo" title="Sales">
                        <i class="fa fa-shopping-cart"></i>
                    </a>
                @endcan
                <button type="button" class="str-icon-btn str-tone-slate" data-toggle="collapse" data-target="#sidebar_menu" aria-label="Toggle Menu">
                    <i class="fa fa-bars"></i>
                </button>
            </div>

            {{-- Desktop Right-Aligned Navigation Toolbar --}}
            <div class="str-desktop-bar">
                {{-- Group 1: Primary Quick Navigation Pills --}}
                <div class="str-btn-group str-hide-md">
                    @can('pos-create')
                        <a class="str-pill str-pill-emerald tip" title="Open Point of Sale" data-placement="bottom"
                            href="{{ auth()->user()?->warehouse_id == 1 || auth()->user()?->warehouse_id === null ? route('admin.pos.create') : route('admin.pos.old-create') }}">
                            <i class="fa fa-th-large"></i>
                            <span>POS Create</span>
                        </a>
                    @endcan
                    @can('pos-list')
                        <a class="str-pill str-pill-blue tip {{ request()->is('admin/pos/list') ? 'is-active' : '' }}" title="POS Sales List" data-placement="bottom"
                            href="{{ route('admin.pos.index') }}">
                            <i class="fa fa-shopping-basket"></i>
                            <span>POS Sales</span>
                        </a>
                    @endcan
                    @can('sales-list')
                        <a class="str-pill str-pill-indigo tip" title="Sales List" data-placement="bottom"
                            href="{{ route('admin.sales.index') }}">
                            <i class="fa fa-list-alt"></i>
                            <span>Sales</span>
                        </a>
                    @endcan
                    @can('routing-health-view')
                        <a class="str-pill str-pill-violet tip" title="Smart Order Routing" data-placement="bottom"
                            href="{{ route('admin.routing.dashboard') }}">
                            <i class="fa fa-random"></i>
                            <span>Routing</span>
                        </a>
                    @endcan
                </div>

                <span class="str-divider str-hide-md"></span>

                {{-- Group 2: Compact Utility Icon Buttons --}}
                <div class="str-btn-group">
                    <a class="str-icon-btn str-tone-indigo tip str-hide-sm" title="Dashboard" data-placement="bottom"
                        href="{{ route('admin.dashboard') }}">
                        <i class="fa fa-dashboard"></i>
                    </a>
                    @can('product-quantity-alert')
                        <a class="str-icon-btn str-tone-amber tip str-hide-sm" title="Quantity Alerts" data-placement="bottom"
                            href="{{ route('admin.report.product_quantity_alerts') }}">
                            <i class="fa fa-exclamation-triangle"></i>
                        </a>
                    @endcan
                    @can('sale-profit')
                        <a class="str-icon-btn str-tone-emerald tip" id="today_profit" title="<span>Today's Profit</span>"
                            data-placement="bottom" data-html="true" href="{{ route('admin.report.sale_profit') }}">
                            <i class="fa fa-line-chart"></i>
                        </a>
                    @endcan
                    @can('customer-list')
                        <a class="str-icon-btn str-tone-sky tip str-hide-sm" title="Customers" data-placement="bottom"
                            href="{{ route('admin.customers.index') }}">
                            <i class="fa fa-users"></i>
                        </a>
                    @endcan

                    {{-- Calculator Dropdown --}}
                    <div class="dropdown str-dropdown str-hide-sm">
                        <a class="str-icon-btn str-tone-slate tip" title="Calculator" data-placement="bottom" href="#" data-toggle="dropdown">
                            <i class="fa fa-calculator"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right calc">
                            <li class="dropdown-content">
                                <span id="inlineCalc"></span>
                            </li>
                        </ul>
                    </div>

                    @can('system-settings')
                        <a class="str-icon-btn str-tone-slate tip str-hide-sm" title="System Settings" data-placement="bottom"
                            href="{{ route('admin.system_settings') }}">
                            <i class="fa fa-cogs"></i>
                        </a>
                    @endcan

                    <a class="str-icon-btn str-tone-rose tip str-hide-sm" title="Clear locally saved data" data-placement="bottom"
                        id="clearLS" href="#">
                        <i class="fa fa-eraser"></i>
                    </a>
                </div>

                <span class="str-divider"></span>

                {{-- Group 3: User Account Dropdown --}}
                <div class="dropdown str-dropdown">
                    <a class="str-account-btn dropdown-toggle" data-toggle="dropdown" href="#">
                        <img alt="{{ Auth::user()->name }}" src="{{ asset('admin') }}/assets/images/male.png" class="str-avatar">
                        <span class="str-user-meta">
                            <span class="str-user-name">{{ Auth::user()->name }}</span>
                            <span class="str-user-role">{{ Auth::user()->getRoleNames()->first() ?? 'Admin' }}</span>
                        </span>
                        <i class="fa fa-angle-down str-caret"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-right str-account-menu">
                        <li class="str-menu-header">
                            <strong>{{ Auth::user()->name }}</strong>
                            <span>{{ Auth::user()->email }}</span>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <a href="{{ route('admin.dashboard') }}">
                                <i class="fa fa-user"></i> Profile
                            </a>
                        </li>
                        @can('system-settings')
                            <li>
                                <a href="{{ route('admin.system_settings') }}">
                                    <i class="fa fa-cogs"></i> Settings
                                </a>
                            </li>
                        @endcan
                        <li class="divider"></li>
                        <li>
                            <a href="{{ route('logout') }}" class="str-logout-link"
                                onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
                                <i class="fa fa-sign-out"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
        {{ csrf_field() }}
    </form>
</header>
