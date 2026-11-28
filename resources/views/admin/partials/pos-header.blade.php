<header id="header" class="navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}"><span class="logo">Admin Panel</span></a>

        <div class="btn-group visible-xs pull-right btn-visible-sm">
            <button class="navbar-toggle btn" type="button" data-toggle="collapse" data-target="#sidebar_menu">
                <span class="fa fa-bars"></span>
            </button>
            <a href="{{ route('admin.sales.index') }}" class="btn">
                <span class="fa fa-shopping-cart"></span>
            </a>
            <a href="admin/pos" class="btn">
                <span class="fa fa-th-large"></span>
            </a>
            <a href="admin/calendar" class="btn">
                <span class="fa fa-calendar"></span>
            </a>
            <a href="admin/users/profile/42" class="btn">
                <span class="fa fa-user"></span>
            </a>
            <a href="admin/logout" class="btn">
                <span class="fa fa-sign-out"></span>
            </a>
        </div>
        <div class="header-nav">
            <ul class="nav navbar-nav pull-right">
                <li class="dropdown">
                    <a class="btn account dropdown-toggle" data-toggle="dropdown" href="#">
                        <img alt="" src="{{ asset('admin') }}/assets/images/male.png" class="mini_avatar img-rounded">

                        <div class="user">
                            <span>Welcome {{ Auth::user()->name }}</span>
                        </div>
                    </a>
                    <ul class="dropdown-menu pull-right">
                        <li>
                            <a href="">
                                <i class="fa fa-user"></i> Profile </a>
                        </li>
                        <li>
                            <a href=""><i class="fa fa-key"></i>
                                Change Password </a>
                        </li>
                        <li class="divider"></li>
                        <li>
                            <!-- <a href="{{ route('logout') }}">
                                <i class="fa fa-sign-out"></i> Logout</a> -->
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('frm-logout').submit();">
                                <i class="fa fa-sign-out"></i>
                                Logout
                            </a>
                            <form id="frm-logout" action="{{ route('logout') }}" method="POST" style="display: none;">
                                {{ csrf_field() }}
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
            <ul class="nav navbar-nav pull-right">
                <li class="dropdown hidden-sm">
                    <a class="btn bpurple tip" title="Dashboard" data-placement="bottom"
                        href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i></a>
                </li>
                @can('sales-list')
                    <li class="dropdown hidden-sm"><a class="btn blightBlue tip" title="Sakes List" data-placement="bottom"
                            href="{{ route('admin.sales.index') }}"><i class="fa fa-list"></i> Sales List</a></li>
                @endcan
                @can('system-settings')
                    <li class="dropdown hidden-sm">
                        <a class="btn bblue tip" title="Settings" data-placement="bottom"
                            href="{{ route('admin.system_settings') }}">
                            <i class="fa fa-cogs"></i>
                        </a>
                    </li>
                @endcan
                <li class="dropdown hidden-sm">
                    <a class="btn bred tip" title="Calculator" data-placement="bottom" href="#" data-toggle="dropdown">
                        <i class="fa fa-calculator"></i>
                    </a>
                    <ul class="dropdown-menu pull-right calc">
                        <li class="dropdown-content">
                            <span id="inlineCalc"></span>
                        </li>
                    </ul>
                </li>
                @can('product-quantity-alert')
                    <li class="dropdown hidden-sm">
                        <a class="btn blightOrange tip" title="Quantity Alerts" data-placement="bottom"
                            href="{{ route('admin.report.product_quantity_alerts') }}">
                            <i class="fa fa-exclamation-triangle"></i>
                        </a>
                    </li>
                @endcan
                @can('pos-list')
                    <li class="{{ request()->is('admin/pos/list') ? 'active' : '' }}">
                        <a class="btn bblue tip" title="POS" data-placement="bottom" href="{{ route('admin.pos.index') }}">
                            <i class="fa fa-heart"></i> <span class="text">
                                POS Sales List</span> </a>
                    </li>
                @endcan
                @can('pos-create')
                    <li class="dropdown hidden-xs">
                        @if (auth()->user()?->warehouse_id == 1 || auth()->user()?->warehouse_id === null)
                            <a class="btn bdarkGreen tip" title="POS" data-placement="bottom"
                                href="{{ route('admin.pos.create') }}">
                                <i class="fa fa-th-large"></i> <span class="padding05">POS Create</span>
                            </a>
                        @else
                            <a class="btn bdarkGreen tip" title="POS" data-placement="bottom"
                                href="{{ route('admin.pos.old-create') }}">
                                <i class="fa fa-th-large"></i> <span class="padding05">POS Create</span>
                            </a>
                        @endif
                    </li>
                @endcan
                <li class="dropdown hidden-xs">
                    <a class="btn bpurple tip open-category" title="Categories" data-placement="bottom" href="javascript:void(0);">
                        <i class="fa fa-th-large"></i> <span class="padding05">Categories</span>
                    </a>
                </li>
                <li class="dropdown hidden-xs">
                    <a class="btn blightBlue tip open-brands" title="Brands" data-placement="bottom" href="javascript:void(0);">
                        <i class="fa fa-tags"></i> <span class="padding05">Brands</span>
                    </a>
                </li>


                <!-- @hasanyrole('SuperAdmin')
    <li class="dropdown">
                                <a class="btn bdarkGreen tip" id="today_profit" title="<span>Today's Profit</span>"
                                    data-placement="bottom" data-html="true" href="{{ route('admin.report.sale_profit') }}"
                                    data-target="">
                                    <i class="fa fa-hourglass-2"></i>
                                </a>
                            </li>
@endhasanyrole -->
                @can('sale-profit')
                    <li class="dropdown">
                        <a class="btn bmGreen tip" id="today_profit" title="<span>Today's Profit</span>"
                            data-placement="bottom" data-html="true" href="{{ route('admin.report.sale_profit') }}"
                            data-target="">
                            <i class="fa fa-hourglass-2"></i>
                        </a>
                    </li>
                @endcan

                @can('customer-list')
                    <li class="dropdown hidden-xs">
                        <a class="btn bblue tip" title="List Open Registers" data-placement="bottom"
                            href="{{ route('admin.customers.index') }}">
                            <i class="fa fa-list"></i>
                        </a>
                    </li>
                @endcan
                <li class="dropdown hidden-xs">
                    <a class="btn bred tip" title="Clear all locally saved data" data-placement="bottom" id="clearLS"
                        href="#">
                        <i class="fa fa-eraser"></i>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</header>