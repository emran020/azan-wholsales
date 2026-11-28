@php
    $authUser = auth()->user();
    $isSuper = (bool) $authUser?->hasRole('SuperAdmin');
    $can = static fn (string $perm): bool => $isSuper || (bool) $authUser?->can($perm);
    $canAny = static fn (array $perms): bool => $isSuper || (bool) $authUser?->canAny($perms);

    $productsOpen = request()->is('admin/products*') || request()->is('admin/group-products*') || request()->is('admin/combo-products*') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') || request()->is('admin/product/quantity_adjustments*') || request()->is('admin/product/quantity-adjustments*') || request()->is('admin/product/stock-notify*') || request()->is('admin/product/adjustment_otp*') || request()->is('admin/generics*') || request()->is('admin/product/sku-stock-import*') || request()->is('admin/product_forms*');
    $purchasesOpen = request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment*') || request()->is('admin/people/supplier/all-details/*');
    $purchaseReturnOpen = request()->is('admin/purchase-return*') || request()->is('admin/purchase/return/invoice*') || request()->is('admin/purchase-return/add-product-return*');
    $transfersOpen = request()->is('admin/transfer*');
    $salesOpen = request()->is('admin/sales') || request()->is('admin/sales/create') || request()->is('admin/sales/redx-settlement*') || request()->is('admin/pos*') || request()->is('admin/people/customers-payment*') || request()->is('admin/people/resellers-payment*') || request()->is('admin/people/resellers/payment-out*');
    $returnsOpen = request()->is('admin/returns*') || request()->is('admin/sales/return/invoice*') || request()->is('admin/sales/customer-refunds*');
    $deliveriesOpen = request()->is('admin/delivery') || request()->is('admin/delivery/create');
    $quotationsOpen = request()->is('admin/quotations*');
    $peopleOpen = request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/customers/points*') || request()->is('admin/people/resellers') || request()->is('admin/people/resellers/deactivated*') || request()->is('admin/people/resellers/notices-tracking*') || request()->is('admin/people/suppliers');
    $accountsOpen = request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*');
    $reportsOpen = request()->is('admin/report*');
    $frontendOpen = request()->is('admin/frontend*') || request()->is('admin/search-history*') || request()->is('admin/reviews*') || request()->is('admin/prescriptions*');
    $settingsOpen = request()->is('admin/settings*');
    $routingOpen = request()->is('admin/routing*');
    $aiOpen = request()->is('admin/ai*');
    $darazOpen = request()->is('admin/daraz*');
@endphp

<div class="sidebar-inner str-sidebar-inner">
    <div class="sidebar-nav nav-collapse collapse navbar-collapse" id="sidebar_menu">
        {{-- Live Sidebar Search Filter --}}
        <div class="str-sidebar-search-wrap">
            <i class="fa fa-search str-sidebar-search-icon"></i>
            <input type="text" id="str-sidebar-search" class="str-sidebar-search" placeholder="Search menu..." autocomplete="off">
            <button type="button" id="str-sidebar-search-clear" class="str-sidebar-search-clear" style="display:none;" aria-label="Clear search">&times;</button>
        </div>

        <ul class="nav main-menu str-main-menu" id="str-main-menu">
            {{-- ==================== OVERVIEW ==================== --}}
            <li class="str-nav-section"><span>Overview</span></li>

            <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fa fa-dashboard"></i>
                    <span class="text">Dashboard</span>
                </a>
            </li>

            @if ($isSuper)
                <li class="{{ request()->is('pulse*') ? 'active' : '' }}">
                    <a href="{{ route('pulse') }}">
                        <i class="fa fa-heartbeat"></i>
                        <span class="text">System Pulse</span>
                    </a>
                </li>
            @endif

            @if ($can('notification-list'))
                <li class="{{ request()->is('admin/notifications*') ? 'active' : '' }}">
                    <a href="{{ route('admin.notifications.index') }}">
                        <i class="fa fa-bell-o"></i>
                        <span class="text">Notifications</span>
                    </a>
                </li>
            @endif

            {{-- ==================== MULTI-WHOLESALER ORDER ROUTING ==================== --}}
            @if ($canAny(['routing-health-view', 'wholesaler-list', 'master-catalog-list', 'dedup-review-manage', 'routed-order-list', 'api-log-list']))
                <li class="str-nav-section"><span>Order Routing</span></li>

                <li class="{{ $routingOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-random"></i>
                        <span class="text">Smart Order Routing</span>
                        <span class="chevron {{ $routingOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $routingOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('routing-health-view'))
                            <li class="{{ request()->is('admin/routing/dashboard') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.dashboard') }}"><i class="fa fa-heartbeat"></i><span class="text">Routing Health</span></a>
                            </li>
                        @endif
                        @if ($can('wholesaler-list'))
                            <li class="{{ request()->is('admin/routing/wholesalers*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.wholesalers.index') }}"><i class="fa fa-truck"></i><span class="text">Wholesalers</span></a>
                            </li>
                        @endif
                        @if ($can('master-catalog-list'))
                            <li class="{{ request()->is('admin/routing/catalog*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.catalog.index') }}"><i class="fa fa-cubes"></i><span class="text">Master Catalog</span></a>
                            </li>
                        @endif
                        @if ($can('dedup-review-manage'))
                            <li class="{{ request()->is('admin/routing/dedup-reviews*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.dedup.index') }}"><i class="fa fa-clone"></i><span class="text">Dedup Review</span></a>
                            </li>
                        @endif
                        @if ($can('master-catalog-list'))
                            <li class="{{ request()->is('admin/routing/stock-movements*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.stock-movements.index') }}"><i class="fa fa-book"></i><span class="text">Stock Ledger</span></a>
                            </li>
                        @endif
                        @if ($can('routed-order-list'))
                            <li class="{{ request()->is('admin/routing/orders*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.orders.index') }}"><i class="fa fa-sitemap"></i><span class="text">Routed Orders</span></a>
                            </li>
                        @endif
                        @if ($can('routed-order-manage'))
                            <li class="{{ request()->is('admin/routing/reseller-api*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.reseller-api.index') }}"><i class="fa fa-key"></i><span class="text">Reseller API Keys</span></a>
                            </li>
                        @endif
                        @if ($can('api-log-list'))
                            <li class="{{ request()->is('admin/routing/api-logs*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.routing.api-logs.index') }}"><i class="fa fa-terminal"></i><span class="text">API Logs</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            {{-- ==================== CATALOG & INVENTORY ==================== --}}
            <li class="str-nav-section"><span>Catalog &amp; Inventory</span></li>

            @if ($canAny(['products-list', 'products-create', 'group-products-list', 'group-products-create', 'combo-products-list', 'combo-products-create', 'stock-notifications-list', 'quantity_adjustments-list', 'quantity_adjustments-create', 'otp-adjustments-list', 'generics-list', 'product-forms-list']))
                <li class="{{ $productsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-barcode"></i>
                        <span class="text">Products</span>
                        <span class="chevron {{ $productsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $productsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('products-list'))
                            <li class="{{ request()->is('admin/products') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.products.index') }}"><i class="fa fa-list"></i><span class="text">List Products</span></a>
                            </li>
                        @endif
                        @if ($can('products-create'))
                            <li class="{{ request()->is('admin/products/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.products.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Product</span></a>
                            </li>
                        @endif
                        @if ($can('group-products-list'))
                            <li class="{{ request()->is('admin/group-products') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.group-products.index') }}"><i class="fa fa-list"></i><span class="text">List Group Products</span></a>
                            </li>
                        @endif
                        @if ($can('group-products-create'))
                            <li class="{{ request()->is('admin/group-products/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.group-products.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Group Product</span></a>
                            </li>
                        @endif
                        @if ($can('combo-products-list'))
                            <li class="{{ request()->is('admin/combo-products') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.combo-products.index') }}"><i class="fa fa-list"></i><span class="text">List Combo Products</span></a>
                            </li>
                        @endif
                        @if ($can('combo-products-create'))
                            <li class="{{ request()->is('admin/combo-products/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.combo-products.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Combo Product</span></a>
                            </li>
                        @endif
                        @if ($can('quantity_adjustments-list'))
                            <li class="{{ request()->is('admin/product/quantity_adjustments') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.quantity_adjustments.index') }}"><i class="fa fa-sliders"></i><span class="text">Quantity Adjustments</span></a>
                            </li>
                        @endif
                        @if ($can('quantity_adjustments-create'))
                            <li class="{{ request()->is('admin/product/quantity-adjustments/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.quantity-adjustments.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Adjustment</span></a>
                            </li>
                        @endif
                        @if ($can('stock-notifications-list'))
                            <li class="{{ request()->is('admin/product/stock-notify') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.product.stock_notify') }}"><i class="fa fa-bell"></i><span class="text">Stock Notified</span></a>
                            </li>
                        @endif
                        @if ($can('otp-adjustments-list'))
                            <li class="{{ request()->is('admin/product/adjustment_otp') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.adjustment_otp') }}"><i class="fa fa-shield"></i><span class="text">Adjustment OTP</span></a>
                            </li>
                        @endif
                        @if ($can('generics-list'))
                            <li class="{{ request()->is('admin/generics*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.generics.index') }}"><i class="fa fa-flask"></i><span class="text">Generics</span></a>
                            </li>
                        @endif
                        @if ($can('product-forms-list'))
                            <li class="{{ request()->is('admin/product_forms*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.product_forms.index') }}"><i class="fa fa-list-alt"></i><span class="text">Product Forms</span></a>
                            </li>
                        @endif
                        @if ($can('products-list'))
                            <li class="{{ request()->is('admin/product/sku-stock-import') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.product.sku_stock_import') }}"><i class="fa fa-file-excel-o"></i><span class="text">Import SKU Stock</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['purchase-list', 'purchase-create', 'supplier-payment-list']))
                <li class="{{ $purchasesOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-shopping-bag"></i>
                        <span class="text">Purchases</span>
                        <span class="chevron {{ $purchasesOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $purchasesOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('purchase-list'))
                            <li class="{{ request()->is('admin/purchase') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase.index') }}"><i class="fa fa-list-ul"></i><span class="text">List Purchases</span></a>
                            </li>
                        @endif
                        @if ($can('purchase-create'))
                            <li class="{{ request()->is('admin/purchase/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Invoice Purchases</span></a>
                            </li>
                        @endif
                        @if ($can('supplier-payment-list'))
                            <li class="{{ request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.supplier-payment.index') }}"><i class="fa fa-money"></i><span class="text">Supplier Payments</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['purchase-return-list', 'purchase-return-create']))
                <li class="{{ $purchaseReturnOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-undo"></i>
                        <span class="text">Purchase Returns</span>
                        <span class="chevron {{ $purchaseReturnOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $purchaseReturnOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('purchase-return-list'))
                            <li class="{{ request()->is('admin/purchase-return') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase-return.index') }}"><i class="fa fa-list-ul"></i><span class="text">List Purchase Returns</span></a>
                            </li>
                        @endif
                        @if ($can('purchase-return-create'))
                            <li class="{{ request()->is('admin/purchase/return/invoice') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase.return.invoice') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Purchase Return</span></a>
                            </li>
                            <li class="{{ request()->is('admin/purchase-return/add-product-return') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.add.purchase_return_by_single_product') }}"><i class="fa fa-plus-circle"></i><span class="text">Single Product Return</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['transfer-list', 'transfer-create', 'online-transfer-list', 'online-transfer-adjustment-list']))
                <li class="{{ $transfersOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-exchange"></i>
                        <span class="text">Transfers</span>
                        <span class="chevron {{ $transfersOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $transfersOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('online-transfer-list'))
                            <li class="{{ request()->is('admin/transfer/online-transfer') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.transfer.online-transfer') }}"><i class="fa fa-cloud-upload"></i><span class="text">Online Transfer</span></a>
                            </li>
                        @endif
                        @if ($can('online-transfer-adjustment-list'))
                            <li class="{{ request()->is('admin/transfer/online-transfer-adjustment') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.transfer.online-transfer-adjustment') }}"><i class="fa fa-wrench"></i><span class="text">Online Adjustment</span></a>
                            </li>
                        @endif
                        @if ($can('transfer-list'))
                            <li class="{{ request()->is('admin/transfer') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.transfer.index') }}"><i class="fa fa-list"></i><span class="text">List Transfers</span></a>
                            </li>
                        @endif
                        @if ($can('transfer-create'))
                            <li class="{{ request()->is('admin/transfer/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.transfer.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Transfer</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            {{-- ==================== SALES & FULFILLMENT ==================== --}}
            <li class="str-nav-section"><span>Sales &amp; Fulfillment</span></li>

            @if ($canAny(['sales-list', 'sales-create', 'customer-payment-list', 'reseller-payment-list', 'pos-list', 'redx-settlement-list']))
                <li class="{{ $salesOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-shopping-cart"></i>
                        <span class="text">Sales &amp; POS</span>
                        <span class="chevron {{ $salesOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $salesOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('sales-list'))
                            <li class="{{ request()->is('admin/sales') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.sales.index') }}"><i class="fa fa-list"></i><span class="text">List Sales</span></a>
                            </li>
                        @endif
                        @if ($can('sales-create'))
                            <li class="{{ request()->is('admin/sales/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.sales.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Sale</span></a>
                            </li>
                        @endif
                        @if ($can('pos-list'))
                            <li class="{{ request()->is('admin/pos') || request()->is('admin/pos/list') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.pos.index') }}"><i class="fa fa-th-large"></i><span class="text">POS Sales</span></a>
                            </li>
                        @endif
                        @if ($can('customer-payment-list'))
                            <li class="{{ request()->is('admin/people/customers-payment*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.customers-payment.index') }}"><i class="fa fa-money"></i><span class="text">Customer Payments</span></a>
                            </li>
                        @endif
                        @if ($can('reseller-payment-list'))
                            <li class="{{ request()->is('admin/people/resellers-payment*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.resellers-payment.index') }}"><i class="fa fa-credit-card"></i><span class="text">Reseller Payments</span></a>
                            </li>
                        @endif
                        @if ($can('redx-settlement-list'))
                            <li class="{{ request()->is('admin/sales/redx-settlement*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.sales.redx-settlement.index') }}"><i class="fa fa-file-text-o"></i><span class="text">RedX Settlement</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['return-list', 'return-create', 'customer-refund-list']))
                <li class="{{ $returnsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-reply"></i>
                        <span class="text">Sales Returns</span>
                        <span class="chevron {{ $returnsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $returnsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('return-list'))
                            <li class="{{ request()->is('admin/returns') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.returns.index') }}"><i class="fa fa-list"></i><span class="text">List Returns</span></a>
                            </li>
                        @endif
                        @if ($can('return-create'))
                            <li class="{{ request()->is('admin/sales/return/invoice') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.sales.return.invoice') }}"><i class="fa fa-plus-circle"></i><span class="text">Invoice Return</span></a>
                            </li>
                        @endif
                        @if ($can('customer-refund-list'))
                            <li class="{{ request()->is('admin/sales/customer-refunds*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.sales.customer_refunds.index') }}"><i class="fa fa-refresh"></i><span class="text">Customer Refunds</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['delivery-list', 'delivery-create']))
                <li class="{{ $deliveriesOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-truck"></i>
                        <span class="text">Deliveries</span>
                        <span class="chevron {{ $deliveriesOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $deliveriesOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('delivery-list'))
                            <li class="{{ request()->is('admin/delivery') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.delivery.index') }}"><i class="fa fa-list"></i><span class="text">List Deliveries</span></a>
                            </li>
                        @endif
                        @if ($can('delivery-create'))
                            <li class="{{ request()->is('admin/delivery/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.delivery.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Delivery</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['quotation-list', 'quotation-create']))
                <li class="{{ $quotationsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-file-text"></i>
                        <span class="text">Quotations</span>
                        <span class="chevron {{ $quotationsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $quotationsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('quotation-list'))
                            <li class="{{ request()->is('admin/quotations') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.quotations.index') }}"><i class="fa fa-list"></i><span class="text">List Quotations</span></a>
                            </li>
                        @endif
                        @if ($can('quotation-create'))
                            <li class="{{ request()->is('admin/quotations/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.quotations.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Quotation</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @hasanyrole('Delivery-Man')
                <li class="{{ request()->is('admin/delivery_man*') || request()->is('admin/delivery-man*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-motorcycle"></i>
                        <span class="text">My Deliveries</span>
                        <span class="chevron {{ request()->is('admin/delivery_man*') || request()->is('admin/delivery-man*') ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ request()->is('admin/delivery_man*') || request()->is('admin/delivery-man*') ? 'display: block' : 'display: none' }}">
                        <li><a class="submenu" href="{{ route('admin.delivery_man.index') }}"><i class="fa fa-list"></i><span class="text">Orders</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.delivery-man.profile') }}"><i class="fa fa-user"></i><span class="text">My Profile</span></a></li>
                    </ul>
                </li>
            @endhasanyrole

            {{-- ==================== PEOPLE & FINANCE ==================== --}}
            <li class="str-nav-section"><span>People &amp; Finance</span></li>

            @if ($canAny(['user-list', 'user-create', 'role-list', 'role-create', 'customer-list', 'customer-create', 'reseller-list', 'reseller-create', 'supplier-list', 'supplier-create']))
                <li class="{{ $peopleOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-users"></i>
                        <span class="text">People</span>
                        <span class="chevron {{ $peopleOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $peopleOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('user-list'))
                            <li class="{{ request()->is('admin/people/users') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.users.index') }}"><i class="fa fa-user"></i><span class="text">List Users</span></a>
                            </li>
                        @endif
                        @if ($can('user-create'))
                            <li class="{{ request()->is('admin/people/users/create') ? 'active' : '' }}">
                                <a class="submenu" href="#" data-toggle="modal" data-target="#modalAddUserForm"><i class="fa fa-user-plus"></i><span class="text">Add User</span></a>
                            </li>
                        @endif
                        @if ($can('role-list'))
                            <li class="{{ request()->is('admin/people/roles') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.roles.index') }}"><i class="fa fa-lock"></i><span class="text">List Roles</span></a>
                            </li>
                        @endif
                        @if ($can('role-create'))
                            <li class="{{ request()->is('admin/people/roles/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.roles.create') }}"><i class="fa fa-plus-circle"></i><span class="text">Add Role</span></a>
                            </li>
                        @endif
                        @if ($can('customer-list'))
                            <li class="{{ request()->is('admin/people/customers') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.customers.index') }}"><i class="fa fa-users"></i><span class="text">List Customers</span></a>
                            </li>
                            <li class="{{ request()->is('admin/people/customers/points') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.customers.points') }}"><i class="fa fa-star"></i><span class="text">Customer Points</span></a>
                            </li>
                        @endif
                        @if ($can('customer-create'))
                            <li>
                                <a class="submenu" href="#" data-toggle="modal" data-target="#modalmenuCustomerADD"><i class="fa fa-plus-circle"></i><span class="text">Add Customer</span></a>
                            </li>
                        @endif
                        @if ($can('reseller-list'))
                            <li class="{{ request()->is('admin/people/resellers') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.resellers.index') }}"><i class="fa fa-handshake-o"></i><span class="text">List Resellers</span></a>
                            </li>
                            <li class="{{ request()->is('admin/people/resellers/notices-tracking*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.resellers.notices_tracking') }}"><i class="fa fa-bullhorn"></i><span class="text">Notice Tracking</span></a>
                            </li>
                        @endif
                        @if ($can('reseller-create'))
                            <li>
                                <a class="submenu" href="#" data-toggle="modal" data-target="#modalmenuResellerADD"><i class="fa fa-plus-circle"></i><span class="text">Add Reseller</span></a>
                            </li>
                        @endif
                        @if ($can('supplier-list'))
                            <li class="{{ request()->is('admin/people/suppliers') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.suppliers.index') }}"><i class="fa fa-building-o"></i><span class="text">List Suppliers</span></a>
                            </li>
                        @endif
                        @if ($can('supplier-create'))
                            <li>
                                <a class="submenu" href="#" data-toggle="modal" data-target="#addSuplliermenuModalForm"><i class="fa fa-plus-circle"></i><span class="text">Add Supplier</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['chart_of_account-list', 'income-list', 'expense-list']))
                <li class="{{ $accountsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-university"></i>
                        <span class="text">Accounts</span>
                        <span class="chevron {{ $accountsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $accountsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('chart_of_account-list'))
                            <li class="{{ request()->is('admin/chart_acounts*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.chart_acounts.index') }}"><i class="fa fa-book"></i><span class="text">Chart of Accounts</span></a>
                            </li>
                        @endif
                        @if ($can('income-list'))
                            <li class="{{ request()->is('admin/income*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.income.index') }}"><i class="fa fa-arrow-down"></i><span class="text">Income</span></a>
                            </li>
                        @endif
                        @if ($can('expense-list'))
                            <li class="{{ request()->is('admin/expense*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.expense.index') }}"><i class="fa fa-arrow-up"></i><span class="text">Expense</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['inventory-report', 'low-inventory-report', 'income-report', 'expense-report', 'balance-report', 'purchase-report', 'sale-report', 'product-quantity-alert', 'product-report', 'adjustment-report', 'transfers-report', 'category-report', 'brand-report', 'customer-report', 'supplier-report', 'staff-report']))
                <li class="{{ $reportsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-bar-chart-o"></i>
                        <span class="text">Reports</span>
                        <span class="chevron {{ $reportsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $reportsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('inventory-report'))
                            <li class="{{ request()->is('admin/report/inventory') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.inventory.index') }}"><i class="fa fa-cubes"></i><span class="text">Inventory Summary</span></a>
                            </li>
                        @endif
                        @if ($can('low-inventory-report'))
                            <li class="{{ request()->is('admin/report/low-inventory') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.low.inventory') }}"><i class="fa fa-exclamation-circle"></i><span class="text">Low Inventory</span></a>
                            </li>
                        @endif
                        @if ($can('balance-report'))
                            <li class="{{ request()->is('admin/report/balance') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.balance') }}"><i class="fa fa-balance-scale"></i><span class="text">Total Balance</span></a>
                            </li>
                        @endif
                        @if ($can('income-report'))
                            <li class="{{ request()->is('admin/report/income') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.income') }}"><i class="fa fa-line-chart"></i><span class="text">Income Report</span></a>
                            </li>
                        @endif
                        @if ($can('expense-report'))
                            <li class="{{ request()->is('admin/report/expense') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.expense') }}"><i class="fa fa-pie-chart"></i><span class="text">Expense Report</span></a>
                            </li>
                        @endif
                        @if ($can('sale-report'))
                            <li class="{{ request()->is('admin/report/sale') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.sale_report') }}"><i class="fa fa-area-chart"></i><span class="text">Sales by Order</span></a>
                            </li>
                            <li class="{{ request()->is('admin/report/sale/product') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.report_product') }}"><i class="fa fa-tag"></i><span class="text">Sales by Product</span></a>
                            </li>
                            <li class="{{ request()->is('admin/report/sale/item') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.item_report') }}"><i class="fa fa-list"></i><span class="text">Sales by Item</span></a>
                            </li>
                        @endif
                        @if ($can('purchase-report'))
                            <li class="{{ request()->is('admin/report/purchase') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.purchase_report') }}"><i class="fa fa-shopping-bag"></i><span class="text">Purchase Report</span></a>
                            </li>
                            <li class="{{ request()->is('admin/report/purchase/product') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_product') }}"><i class="fa fa-tags"></i><span class="text">Purchase by Product</span></a>
                            </li>
                            <li class="{{ request()->is('admin/report/purchase/item') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_item') }}"><i class="fa fa-list-alt"></i><span class="text">Purchase by Item</span></a>
                            </li>
                        @endif
                        @if ($can('transfers-report'))
                            <li class="{{ request()->is('admin/report/transfers') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.transfers_report') }}"><i class="fa fa-exchange"></i><span class="text">Transfers Report</span></a>
                            </li>
                        @endif
                        @if ($can('product-quantity-alert'))
                            <li class="{{ request()->is('admin/report/product-quantity-alerts') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.product_quantity_alerts') }}"><i class="fa fa-warning"></i><span class="text">Quantity Alerts</span></a>
                            </li>
                        @endif
                        @if ($can('product-report'))
                            <li class="{{ request()->is('admin/report/product') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.product_report') }}"><i class="fa fa-barcode"></i><span class="text">Products Report</span></a>
                            </li>
                        @endif
                        @if ($can('adjustment-report'))
                            <li class="{{ request()->is('admin/report/adjustment') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.adjustment_report') }}"><i class="fa fa-sliders"></i><span class="text">Adjustments Report</span></a>
                            </li>
                        @endif
                        @if ($can('category-report'))
                            <li class="{{ request()->is('admin/report/category') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.category_report') }}"><i class="fa fa-folder-open"></i><span class="text">Categories Report</span></a>
                            </li>
                        @endif
                        @if ($can('brand-report'))
                            <li class="{{ request()->is('admin/report/brand') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.brand_report') }}"><i class="fa fa-bookmark"></i><span class="text">Brands Report</span></a>
                            </li>
                            <li class="{{ request()->is('admin/report/brand/product') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.brand_product_report') }}"><i class="fa fa-cubes"></i><span class="text">Brand Products</span></a>
                            </li>
                        @endif
                        @if ($can('customer-report'))
                            <li class="{{ request()->is('admin/report/customer') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.customer_report') }}"><i class="fa fa-users"></i><span class="text">Customers Report</span></a>
                            </li>
                        @endif
                        @if ($can('supplier-report'))
                            <li class="{{ request()->is('admin/report/supplier') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.supplier_report') }}"><i class="fa fa-building"></i><span class="text">Suppliers Report</span></a>
                            </li>
                        @endif
                        @if ($can('staff-report'))
                            <li class="{{ request()->is('admin/report/staff') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.report.staff_report') }}"><i class="fa fa-id-badge"></i><span class="text">Staff Report</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            {{-- ==================== STOREFRONT & SYSTEM ==================== --}}
            <li class="str-nav-section"><span>Storefront &amp; System</span></li>

            @if ($canAny(['slider-list', 'blog-list', 'eutube-list', 'social-event-list', 'page-list', 'home-offer-list', 'campaign-offer-list', 'pop-up-list', 'special-offer-list', 'faq-list', 'review-list']))
                <li class="{{ $frontendOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-globe"></i>
                        <span class="text">Front End CMS</span>
                        <span class="chevron {{ $frontendOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $frontendOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('slider-list'))
                            <li><a class="submenu" href="{{ route('admin.sliders.index') }}"><i class="fa fa-picture-o"></i><span class="text">Sliders</span></a></li>
                        @endif
                        @if ($can('blog-list'))
                            <li><a class="submenu" href="{{ route('admin.blogs.index') }}"><i class="fa fa-newspaper-o"></i><span class="text">Blogs</span></a></li>
                        @endif
                        @if ($can('eutube-list'))
                            <li><a class="submenu" href="{{ route('admin.eutube.index') }}"><i class="fa fa-youtube-play"></i><span class="text">Videos</span></a></li>
                        @endif
                        @if ($can('social-event-list'))
                            <li><a class="submenu" href="{{ route('admin.social_events.index') }}"><i class="fa fa-calendar"></i><span class="text">Social Events</span></a></li>
                        @endif
                        @if ($can('page-list'))
                            <li><a class="submenu" href="{{ route('admin.page') }}"><i class="fa fa-file-o"></i><span class="text">Pages</span></a></li>
                        @endif
                        @if ($can('home-offer-list'))
                            <li><a class="submenu" href="{{ route('admin.homeoffer.index') }}"><i class="fa fa-gift"></i><span class="text">Home Offers</span></a></li>
                        @endif
                        @if ($can('campaign-offer-list'))
                            <li><a class="submenu" href="{{ route('admin.campaignoffer.index') }}"><i class="fa fa-bullhorn"></i><span class="text">Campaigns</span></a></li>
                        @endif
                        @if ($can('pop-up-list'))
                            <li><a class="submenu" href="{{ route('admin.pop-up.index') }}"><i class="fa fa-window-restore"></i><span class="text">Pop-Ups</span></a></li>
                        @endif
                        @if ($can('special-offer-list'))
                            <li><a class="submenu" href="{{ route('admin.special-offers.index') }}"><i class="fa fa-percent"></i><span class="text">Special Offers</span></a></li>
                        @endif
                        @if ($can('faq-list'))
                            <li><a class="submenu" href="{{ route('admin.faqs.index') }}"><i class="fa fa-question-circle"></i><span class="text">FAQs</span></a></li>
                        @endif
                        <li><a class="submenu" href="{{ route('admin.search.history') }}"><i class="fa fa-search"></i><span class="text">Search History</span></a></li>
                        @if ($can('review-list'))
                            <li><a class="submenu" href="{{ route('admin.reviews.index') }}"><i class="fa fa-star-o"></i><span class="text">Reviews</span></a></li>
                        @endif
                        <li><a class="submenu" href="{{ route('admin.prescriptions.index') }}"><i class="fa fa-file-text-o"></i><span class="text">Prescriptions</span></a></li>
                    </ul>
                </li>
            @endif

            @if ($canAny(['system-settings', 'brand-list', 'category-list', 'warehouse-list', 'coupon-list', 'tax-list', 'unit-list', 'currency-list']))
                <li class="{{ $settingsOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-cogs"></i>
                        <span class="text">Settings</span>
                        <span class="chevron {{ $settingsOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $settingsOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('system-settings'))
                            <li><a class="submenu" href="{{ route('admin.system_settings') }}"><i class="fa fa-cog"></i><span class="text">System Settings</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.sitesettings.index') }}"><i class="fa fa-sliders"></i><span class="text">Site Settings</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.logo.index') }}"><i class="fa fa-image"></i><span class="text">Change Logo</span></a></li>
                        @endif
                        @if ($can('brand-list'))
                            <li><a class="submenu" href="{{ route('admin.brands.index') }}"><i class="fa fa-bookmark"></i><span class="text">Brands</span></a></li>
                        @endif
                        @if ($can('category-list'))
                            <li><a class="submenu" href="{{ route('admin.categories.index') }}"><i class="fa fa-folder"></i><span class="text">All Categories</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.category.bulk_import') }}"><i class="fa fa-upload"></i><span class="text">Bulk Category Import</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.category.slider_list') }}"><i class="fa fa-sliders"></i><span class="text">Slider Categories</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.category.promo_list') }}"><i class="fa fa-bullhorn"></i><span class="text">Promo Categories</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.category.special') }}"><i class="fa fa-star"></i><span class="text">Special Categories</span></a></li>
                            <li><a class="submenu" href="{{ route('admin.category.home') }}"><i class="fa fa-home"></i><span class="text">Home Categories</span></a></li>
                        @endif
                        @if ($can('coupon-list'))
                            <li><a class="submenu" href="{{ route('admin.coupon.index') }}"><i class="fa fa-ticket"></i><span class="text">Coupons</span></a></li>
                        @endif
                        @if ($can('promo-list'))
                            <li><a class="submenu" href="{{ route('admin.promo.index') }}"><i class="fa fa-bullhorn"></i><span class="text">Promo Ads</span></a></li>
                        @endif
                        @if ($can('warehouse-list'))
                            <li><a class="submenu" href="{{ route('admin.warehouses.index') }}"><i class="fa fa-building"></i><span class="text">Warehouses</span></a></li>
                        @endif
                        @if ($can('unit-list'))
                            <li><a class="submenu" href="{{ route('admin.units.index') }}"><i class="fa fa-balance-scale"></i><span class="text">Units</span></a></li>
                        @endif
                        @if ($can('product-color-list'))
                            <li><a class="submenu" href="{{ route('admin.productcolor.index') }}"><i class="fa fa-paint-brush"></i><span class="text">Colors</span></a></li>
                        @endif
                        @if ($can('product-size-list'))
                            <li><a class="submenu" href="{{ route('admin.productsize.index') }}"><i class="fa fa-arrows-h"></i><span class="text">Sizes</span></a></li>
                        @endif
                        @if ($can('packet-size-list'))
                            <li><a class="submenu" href="{{ route('admin.packetsize.index') }}"><i class="fa fa-cube"></i><span class="text">Packet Sizes</span></a></li>
                        @endif
                        @if ($can('customer-group-list'))
                            <li><a class="submenu" href="{{ route('admin.customer_groups.index') }}"><i class="fa fa-users"></i><span class="text">Customer Groups</span></a></li>
                        @endif
                        @if ($can('expense-category-list'))
                            <li><a class="submenu" href="{{ route('admin.expense_categories.index') }}"><i class="fa fa-tags"></i><span class="text">Expense Categories</span></a></li>
                        @endif
                        @if ($can('tax-list'))
                            <li><a class="submenu" href="{{ route('admin.tax.index') }}"><i class="fa fa-percent"></i><span class="text">Tax Rates</span></a></li>
                        @endif
                        @if ($can('currency-list'))
                            <li><a class="submenu" href="{{ route('admin.currencies.index') }}"><i class="fa fa-money"></i><span class="text">Currencies</span></a></li>
                        @endif
                        <li><a class="submenu" href="{{ route('admin.divisions.index') }}"><i class="fa fa-map-marker"></i><span class="text">Divisions</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.districts.index') }}"><i class="fa fa-map-pin"></i><span class="text">Districts</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.areas.index') }}"><i class="fa fa-location-arrow"></i><span class="text">Areas</span></a></li>
                    </ul>
                </li>
            @endif

            @if ($canAny(['ai-skill-list', 'ai-text-generate', 'ai-cost-view', 'ai-provider-list']))
                <li class="{{ $aiOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-magic"></i>
                        <span class="text">AI Studio</span>
                        <span class="chevron {{ $aiOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $aiOpen ? 'display: block' : 'display: none' }}">
                        @if ($can('ai-text-generate'))
                            <li class="{{ request()->is('admin/ai/drafts*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.ai.drafts.index') }}"><i class="fa fa-file-text-o"></i><span class="text">Drafts</span></a>
                            </li>
                        @endif
                        @if ($can('ai-skill-list'))
                            <li class="{{ request()->is('admin/ai/skills*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.ai.skills.index') }}"><i class="fa fa-sliders"></i><span class="text">Skills</span></a>
                            </li>
                        @endif
                        @if ($can('ai-cost-view'))
                            <li class="{{ request()->is('admin/ai/usage*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.ai.usage.index') }}"><i class="fa fa-bar-chart"></i><span class="text">Usage &amp; Cost</span></a>
                            </li>
                        @endif
                        @if ($can('ai-provider-list'))
                            <li class="{{ request()->is('admin/ai/providers*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.ai.providers.index') }}"><i class="fa fa-plug"></i><span class="text">Providers</span></a>
                            </li>
                        @endif
                    </ul>
                </li>
            @endif

            @if ($canAny(['daraz-view', 'daraz-manage']))
                <li class="{{ $darazOpen ? 'active' : '' }}">
                    <a class="dropmenu" href="#">
                        <i class="fa fa-shopping-bag"></i>
                        <span class="text">Daraz Sync</span>
                        <span class="chevron {{ $darazOpen ? 'opened' : 'closed' }}"></span>
                    </a>
                    <ul style="{{ $darazOpen ? 'display: block' : 'display: none' }}">
                        <li><a class="submenu" href="{{ route('admin.daraz.settings') }}"><i class="fa fa-cogs"></i><span class="text">Settings &amp; Price %</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.daraz.categories') }}"><i class="fa fa-sitemap"></i><span class="text">Category Mapping</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.daraz.products') }}"><i class="fa fa-cubes"></i><span class="text">Products Sync</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.daraz.orders') }}"><i class="fa fa-shopping-cart"></i><span class="text">Daraz Orders</span></a></li>
                        <li><a class="submenu" href="{{ route('admin.daraz.logs') }}"><i class="fa fa-list-alt"></i><span class="text">Sync Logs</span></a></li>
                    </ul>
                </li>
            @endif

            @if ($can('activity-log-list'))
                <li class="{{ request()->is('admin/activity-logs*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activity-logs.index') }}">
                        <i class="fa fa-history"></i>
                        <span class="text">Activity Logs</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <a href="#" id="main-menu-act" class="full visible-md visible-lg" title="Collapse Sidebar">
        <i class="fa fa-angle-double-left"></i>
    </a>
</div>

<script type="text/javascript">
    (function () {
        var input = document.getElementById('str-sidebar-search');
        var clearBtn = document.getElementById('str-sidebar-search-clear');
        var menu = document.getElementById('str-main-menu');
        if (!input || !menu) return;

        function filterMenu() {
            var q = (input.value || '').trim().toLowerCase();
            if (clearBtn) clearBtn.style.display = q ? 'inline-flex' : 'none';

            var items = menu.children;
            for (var i = 0; i < items.length; i++) {
                var li = items[i];
                if (li.classList.contains('str-nav-section')) {
                    li.style.display = q ? 'none' : '';
                    continue;
                }

                var subList = li.querySelector('ul');
                var linkText = (li.querySelector('a') ? li.querySelector('a').textContent : '').toLowerCase();

                if (!q) {
                    li.style.display = '';
                    if (subList) {
                        var subLis = subList.children;
                        for (var j = 0; j < subLis.length; j++) subLis[j].style.display = '';
                        subList.style.display = li.classList.contains('active') ? 'block' : 'none';
                    }
                    continue;
                }

                if (!subList) {
                    li.style.display = linkText.indexOf(q) !== -1 ? '' : 'none';
                } else {
                    var parentMatches = linkText.indexOf(q) !== -1;
                    var anyChildMatch = false;
                    var subLis2 = subList.children;
                    for (var k = 0; k < subLis2.length; k++) {
                        var childText = subLis2[k].textContent.toLowerCase();
                        var match = parentMatches || childText.indexOf(q) !== -1;
                        subLis2[k].style.display = match ? '' : 'none';
                        if (match) anyChildMatch = true;
                    }
                    li.style.display = anyChildMatch ? '' : 'none';
                    subList.style.display = anyChildMatch ? 'block' : 'none';
                }
            }
        }

        input.addEventListener('input', filterMenu);
        if (clearBtn) {
            clearBtn.addEventListener('click', function () {
                input.value = '';
                filterMenu();
                input.focus();
            });
        }
    })();
</script>
