<div class="sidebar-inner">
    <div class="sidebar-nav nav-collapse collapse navbar-collapse" id="sidebar_menu">

        <ul class="nav main-menu">

            @hasanyrole('SuperAdmin')
            <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"> <i class="fa fa-dashboard"></i>
                    <span class="text">Dashboard</span> </a>
            </li>
            <li class="{{ request()->is('pulse*') ? 'active' : '' }}">
                <a href="{{ route('pulse') }}"> <i class="fa fa-heartbeat"></i>
                    <span class="text">Pulse</span> </a>
            </li>
            @else
                <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"> <i class="fa fa-dashboard"></i>
                        <span class="text">Dashboard</span> </a>
                </li>
                @endhasanyrole



                @hasanyrole('SuperAdmin')
                <li
                    class="{{ request()->is('admin/products*') || request()->is('admin/group-products/create') || request()->is('admin/combo-products*') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity-adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products*') || request()->is('admin/product/stock-notify') || request()->is('admin/product/adjustment_otp') || request()->is('admin/generics*') ||request()->is('admin/product/sku-stock-import')  || request()->is('admin/product_forms*') ? 'active' : ''  }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-barcode"></i> <span class="text">Products
                        </span> <span class="chevron closed"></span> </a>
                    <ul
                        style="{{ request()->is('admin/products*') || request()->is('admin/group-products/create') || request()->is('admin/combo-products*') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity-adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products*') || request()->is('admin/product/stock-notify') || request()->is('admin/product/adjustment_otp') || request()->is('admin/generics*') || request()->is('admin/product/sku-stock-import')  || request()->is('admin/product_forms*') ? 'display: block' : 'display: none' }}">
                        <li id=""
                            class="{{ request()->is('admin/products') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') ? 'active' : '' }}">
                            <a class="submenu " href="{{ route('admin.products.index') }}"> <i class="fa fa-list"></i> <span
                                    class="text">List Products</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/products/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.products.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Product</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/group-products') ? 'active' : '' }}">
                            <a class="submenu " href="{{ route('admin.group-products.index') }}"> <i class="fa fa-list"></i>
                                <span class="text">List Group Products</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/group-products/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.group-products.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Group Product</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/combo-products') ? 'active' : '' }}">
                            <a class="submenu " href="{{ route('admin.combo-products.index') }}"> <i
                                    class="fa fa-list"></i>
                                <span class="text">List Combo Products</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/combo-products/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.combo-products.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Combo Product</span>
                            </a>
                        </li>
                        <li id=""
                            class="{{ request()->is('admin/product/quantity_adjustments') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quantity_adjustments.index') }}"> <i
                                    class="fa fa-list"></i> <span class="text">Quantity Adjustments</span>
                            </a>
                        </li>
                        <li id=""
                            class="{{ request()->is('admin/product/quantity-adjustments/create') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.quantity-adjustments.create') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text">Add Adjustment</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/product/stock-notify') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.stock_notify') }}"> <i class="fa fa-list"></i>
                                <span class="text">Stock Notified Products</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/product/adjustment_otp') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.adjustment_otp') }}"> <i class="fa fa-list"></i> <span
                                    class="text">Adjustment OTP</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/generics*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.generics.index') }}"> <i class="fa fa-medkit"></i> <span
                                    class="text">Generics</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/product_forms*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product_forms.index') }}"> <i class="fa fa-list-alt"></i> <span
                                    class="text">Product Forms</span>
                            </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/product/sku-stock-import') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.sku_stock_import') }}"> <i
                                    class="fa fa-file-excel-o"></i> <span class="text">Import SKU Stock</span>
                            </a>
                        </li>

                        {{-- <li id="products_import_csv">
                            <a class="submenu" href="#"> <i class="fa fa-file-text"></i> <span
                                    class="text"> Import Products</span> </a>
                        </li>
                        <li id="products_print_barcodes">
                            <a class="submenu" href="#"> <i class="fa fa-tags"></i> <span class="text">
                                    Print Barcode/Label</span> </a>
                        </li> --}}
                        {{-- <li id="products_stock_counts"
                            class="{{ request()->is('admin/product/stock_counts') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.stock_counts') }}"> <i
                                    class="fa fa-list-ol"></i> <span class="text"> Stock Counts</span> </a>
                        </li>
                        <li id="products_count_stock"
                            class="{{ request()->is('admin/product/count_stock') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.product.count_stock') }}"> <i
                                    class="fa fa-plus-circle"></i> <span class="text"> Count Stock</span> </a>
                        </li> --}}

                    </ul>
                </li>
                @else
                    @canany(['products-list', 'products-create', 'group-products-list', 'group-products-create',
                        'combo-products-list', 'combo-products-create', 'stock-notifications-list', 'stock-notifications-create',
                        'stock-notifications-edit', 'stock-notifications-delete', 'quantity_adjustments-list',
                        'quantity_adjustments-create', 'quantity_adjustments-edit', 'quantity_adjustments-delete',
                        'otp-adjustments-list', 'otp-adjustments-create', 'otp-adjustments-edit', 'otp-adjustments-delete',
                        'generics-list', 'product-forms-list'])
                        <li
                            class="{{ request()->is('admin/products*') || request()->is('admin/group-products/create') || request()->is('admin/combo-products*') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity-adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products*') || request()->is('admin/product/stock-notify') || request()->is('admin/product/adjustment_otp') || request()->is('admin/generics*') || request()->is('admin/product/sku-stock-import') || request()->is('admin/product_forms*') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-barcode"></i> <span class="text">Products
                            </span> <span class="chevron closed"></span> </a>
                            <ul
                                style="{{ request()->is('admin/products*') || request()->is('admin/group-products/create') || request()->is('admin/combo-products*') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') || request()->is('admin/product/quantity_adjustments') || request()->is('admin/product/quantity-adjustments/create') || request()->is('admin/product/count_stock') || request()->is('admin/product/stock_counts') || request()->is('admin/group-products*') || request()->is('admin/product/stock-notify') || request()->is('admin/product/adjustment_otp') || request()->is('admin/generics*') || request()->is('admin/product_forms*') || request()->is('admin/product/sku-stock-import') ? 'display: block' : 'display: none' }}">
                                @can('products-list')
                                    <li id=""
                                        class="{{ request()->is('admin/products') || request()->is('admin/product/all-details*') || request()->is('admin/sales/sales-search*') ? 'active' : '' }}">
                                        <a class="submenu " href="{{ route('admin.products.index') }}"> <i class="fa fa-list"></i>
                                            <span class="text">List Products</span> </a>
                                    </li>
                                @endcan
                                @can('products-create')
                                    <li id="" class="{{ request()->is('admin/products/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.products.create') }}"> <i
                                                class="fa fa-plus-circle"></i> <span class="text">Add Product</span> </a>
                                    </li>
                                @endcan

                                @can('group-products-list')
                                    <li id="" class="{{ request()->is('admin/group-products') ? 'active' : '' }}">
                                        <a class="submenu " href="{{ route('admin.group-products.index') }}"> <i
                                                class="fa fa-list"></i>
                                            <span class="text">List Group Products</span>
                                        </a>
                                    </li>
                                @endcan


                                @can('group-products-create')
                                    <li id="" class="{{ request()->is('admin/group-products/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.group-products.create') }}"> <i
                                                class="fa fa-plus-circle"></i> <span class="text">Add Group Product</span>
                                        </a>
                                    </li>
                                @endcan


                                @can('combo-products-list')
                                    <li id="" class="{{ request()->is('admin/combo-products') ? 'active' : '' }}">
                                        <a class="submenu " href="{{ route('admin.combo-products.index') }}"> <i
                                                class="fa fa-list"></i>
                                            <span class="text">List Combo Products</span>
                                        </a>
                                    </li>
                                @endcan


                                @can('combo-products-create')
                                    <li id="" class="{{ request()->is('admin/combo-products/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.combo-products.create') }}"> <i
                                                class="fa fa-plus-circle"></i> <span class="text">Add Combo Product</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('quantity_adjustments-list')
                                    <li id=""
                                        class="{{ request()->is('admin/product/quantity_adjustments') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.quantity_adjustments.index') }}"> <i
                                                class="fa fa-list"></i> <span class="text">Quantity Adjustments</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('quantity_adjustments-create')
                                    <li id=""
                                        class="{{ request()->is('admin/product/quantity-adjustments/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.quantity-adjustments.create') }}"> <i
                                                class="fa fa-plus-circle"></i> <span class="text">Add Adjustment</span>
                                        </a>
                                    </li>
                                @endcan

                                @can('stock-notifications-list')
                                    <li id="" class="{{ request()->is('admin/product/stock-notify') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.product.stock_notify') }}">
                                            <i class="fa fa-list"></i>
                                            <span class="text">Stock Notified Products</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('otp-adjustments-list')
                                    <li id="" class="{{ request()->is('admin/product/adjustment_otp') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.adjustment_otp') }}"> <i class="fa fa-list"></i>
                                            <span class="text">Adjustment OTP</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('generics-list')
                                    <li id="" class="{{ request()->is('admin/generics*') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.generics.index') }}"> <i class="fa fa-medkit"></i>
                                            <span class="text">Generics</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('product-forms-list')
                                    <li id="" class="{{ request()->is('admin/product_forms*') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.product_forms.index') }}"> <i class="fa fa-list-alt"></i>
                                            <span class="text">Product Forms</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('products-list')
                                    <li id="" class="{{ request()->is('admin/product/sku-stock-import') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.product.sku_stock_import') }}"> <i
                                                class="fa fa-file-excel-o"></i> <span class="text">Import SKU Stock</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcan
                    @endhasanyrole
                    @canany(['medicine-products-list', 'medicine-products-create'])
                        <li
                            class="{{ request()->is('admin/medicine-products*') || request()->is('admin/product/all-medecine-details*') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-medkit"></i> <span class="text">Sa Products
                    </span> <span class="chevron closed"></span> </a>
                            <ul
                                style="{{ request()->is('admin/medicine-products*') || request()->is('admin/product/all-medecine-details*') ? 'display: block' : 'display: none' }}">
                                @can('medicine-products-list')
                                    <li id="" class="{{ request()->is('admin/medicine-products') || request()->is('admin/product/all-medecine-details*') ? 'active' : '' }}">
                                        <a class="submenu " href="{{ route('admin.medicine-products.index') }}"> <i
                                                class="fa fa-list"></i>
                                            <span class="text">List Medicine Products</span>
                                        </a>
                                    </li>
                                @endcan
                                @can('medicine-products-create')
                                    <li id="" class="{{ request()->is('admin/medicine-products/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.medicine-products.create') }}"> <i
                                                class="fa fa-plus-circle"></i> <span class="text">Add Medicine Product</span>
                                        </a>
                                    </li>
                                @endcan
                            </ul>
                        </li>
                    @endcanany
                    @hasanyrole('SuperAdmin')
                    <li
                        class="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'active' : '' }}">
                        <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                            <span class="text">Purchases </span>
                            <span class="chevron closed"></span> </a>
                        <ul
                            style="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'display: block' : 'display: none' }}">


                            <li class="{{ request()->is('admin/purchase') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase.index') }}"> <i class="fa fa-list-ul"></i>
                                    <span class="text">List Purchases</span> </a>
                            </li>

                            <li class="{{ request()->is('admin/purchase/create') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.purchase.create') }}"> <i
                                        class="fa fa-plus-circle"></i> <span class="text">Invoice Purchases</span> </a>
                            </li>

                            <li class="{{ request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'active' : '' }}">
                                <a class="submenu" href="{{ route('admin.supplier-payment.index') }}"> <i
                                        class="fa fa-money"></i> <span class="text">Supplier Payments</span>
                                </a>
                            </li>


                            {{-- <li id="purchases_purchase_by_csv">
                                <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                        class="text"> Add Purchase by CSV</span> </a>
                            </li> --}}

                        </ul>
                    </li>
                    @else
                        @canany(['purchase-list', 'purchase-create', 'supplier-payment-list', 'supplier-payment-create',
                            'supplier-payment-edit', 'supplier-payment-delete'])
                            <li
                                class="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'active' : '' }}">
                                <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                                    <span class="text">Purchases </span>
                                    <span class="chevron closed"></span> </a>
                                <ul
                                    style="{{ request()->is('admin/purchase') || request()->is('admin/purchase/create') || request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'display: block' : 'display: none' }}">

                                    @can('purchase-list')
                                        <li class="{{ request()->is('admin/purchase') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.purchase.index') }}"> <i class="fa fa-list-ul"></i>
                                                <span class="text">List Purchases</span> </a>
                                        </li>
                                    @endcan

                                    @can('purchase-create')
                                        <li class="{{ request()->is('admin/purchase/create') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.purchase.create') }}"> <i
                                                    class="fa fa-plus-circle"></i> <span class="text">Invoice Purchases</span> </a>
                                        </li>
                                    @endcan

                                    @can('supplier-payment-list')
                                        <li class="{{ request()->is('admin/people/supplier-payment') || request()->is('admin/people/supplier/all-details/*') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.supplier-payment.index') }}"> <i
                                                    class="fa fa-money"></i> <span class="text">Supplier Payments</span>
                                            </a>
                                        </li>
                                    @endcan
                                    {{-- <li id="purchases_purchase_by_csv">
                                    <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                            class="text"> Add Purchase by CSV</span> </a>
                                </li> --}}

                                </ul>
                            </li>
                        @endcanany
                        @endhasanyrole

                        @canany(['medicine-purchase-list', 'medicine-purchase-create'])
                            <li class="{{ request()->is('admin/medicine-purchase*') ? 'active' : '' }}">
                                <a class="dropmenu" href="#"> <i class="fa fa-medkit"></i>
                                    <span class="text">Medicine Purchases </span>
                                    <span class="chevron closed"></span> </a>
                                <ul style="{{ request()->is('admin/medicine-purchase*') ? 'display: block' : 'display: none' }}">
                                    @can('medicine-purchase-list')
                                        <li class="{{ request()->is('admin/medicine-purchase') || request()->is('admin/medicine-purchase/*') && ! request()->is('admin/medicine-purchase/create') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.medicine-purchase.index') }}"> <i class="fa fa-list-ul"></i>
                                                <span class="text">List Medicine Purchases</span> </a>
                                        </li>
                                    @endcan
                                    @can('medicine-purchase-create')
                                        <li class="{{ request()->is('admin/medicine-purchase/create') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.medicine-purchase.create') }}"> <i class="fa fa-plus-circle"></i>
                                                <span class="text">Add Medicine Purchase</span> </a>
                                        </li>
                                    @endcan
                                </ul>
                            </li>
                        @endcanany



                        @hasanyrole('SuperAdmin')
                        <li
                            class="{{ request()->is('admin/purchase-return') || request()->is('admin/purchase/return/invoice') || request()->is('admin/purchase-return-single-product') ? 'active' : '' }}">
                            <a class="dropmenu" href="#"> <i class="fa fa-star-o"></i>
                                <span class="text">Purchase Returns</span>
                                <span class="chevron closed"></span> </a>
                            <ul
                                style="{{ request()->is('admin/purchase-return') || request()->is('admin/purchase/return/invoice') || request()->is('admin/purchase-return-single-product') ? 'display: block' : 'display: none' }}">
                                <li class="{{ request()->is('admin/purchase-return') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.purchase-return.index') }}"> <i
                                            class="fa fa-list-ul"></i> <span class="text">List Purchase Returns</span>
                                    </a>
                                </li>
                                <li class="{{ request()->is('admin/purchase/return/invoice') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.purchase.return.invoice') }}"> <i
                                            class="fa fa-plus-circle"></i> <span class="text">Add Purchase
                                    Return</span> </a>
                                </li>
                                <li class="{{ request()->is('admin/purchase-return-single-product') ? 'active' : '' }}">
                                    <a class="submenu" href="{{ route('admin.add.purchase_return_by_single_product') }}"> <i
                                            class="fa fa-plus-circle"></i> <span class="text">Add Product Purchase
                                    Return</span> </a>
                                </li>

                            </ul>
                        </li>
                        @else
                            @canany(['purchase-return-list', 'purchase-return-create', 'add-purchase-return-by-single-product'])
                                <li
                                    class="{{ request()->is('admin/purchase-return') || request()->is('admin/purchase/return/invoice') || request()->is('admin/purchase-return-single-product') ? 'active' : '' }}">
                                    <a class="dropmenu" href="#"> <i class="fa fa-star-o"></i>
                                        <span class="text">Purchase Returns</span>
                                        <span class="chevron closed"></span> </a>
                                    <ul
                                        style="{{ request()->is('admin/purchase-return') || request()->is('admin/purchase/return/invoice') || request()->is('admin/purchase-return-single-product') ? 'display: block' : 'display: none' }}">

                                        @can('purchase-return-list')
                                            <li class="{{ request()->is('admin/purchase-return') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.purchase-return.index') }}"> <i
                                                        class="fa fa-list-ul"></i> <span class="text">List Purchase Returns</span>
                                                </a>
                                            </li>
                                        @endcan
                                        @can('purchase-return-create')
                                            <li class="{{ request()->is('admin/purchase/return/invoice') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.purchase.return.invoice') }}"> <i
                                                        class="fa fa-plus-circle"></i> <span class="text">Add Purchase
                                            Return</span> </a>
                                            </li>
                                        @endcan
                                        @can('add-purchase-return-by-single-product')
                                            <li class="{{ request()->is('admin/purchase-return-single-product') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.add.purchase_return_by_single_product') }}"> <i
                                                        class="fa fa-plus-circle"></i> <span class="text">Add Product Purchase
                                            Return</span> </a>
                                            </li>
                                        @endcan

                                    </ul>
                                </li>
                            @endcanany
                            @endhasanyrole

                            @hasanyrole('SuperAdmin')
                            <li class="{{ request()->is('admin/transfer*') || request()->is('admin/online-transfer') || request()->is('admin/online-transfer-adjustment') ? 'active' : '' }}">
                                <a class="dropmenu" href="#"> <i class="fa fa-retweet"></i>
                                    <span class="text">Transfers </span><span class="chevron closed"></span> </a>
                                <ul style="{{ request()->is('admin/transfer*') || request()->is('admin/online-transfer') || request()->is('admin/online-transfer-adjustment') ? 'display: block' : 'display: none' }}">
                                    <li id="" class="{{ request()->is('admin/online-transfer') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.transfer.online-transfer') }}"> <i class="fa fa-list-ul"></i>
                                            <span class="text">Online Transfer</span>
                                        </a>
                                    </li>
                                    <li id="" class="{{ request()->is('admin/online-transfer-adjustment') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.transfer.online-transfer-adjustment') }}"> <i class="fa fa-list-ul"></i>
                                            <span class="text">Online Adjustment Transfer</span>
                                        </a>
                                    </li>
                                    <li id="" class="{{ request()->is('admin/transfer') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.transfer.index') }}"> <i class="fa fa-list-ul"></i>
                                            <span class="text">List Transfer</span>
                                        </a>
                                    </li>
                                    <li id="" class="{{ request()->is('admin/transfer/create') ? 'active' : '' }}">
                                        <a class="submenu" href="{{ route('admin.transfer.create') }}"> <i
                                                class="fa fa-plus-circle"></i>
                                            <span class="text">Add Transfer </span>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                            @else
                                @canany(['transfer-list', 'transfer-create', 'online-transfer-list', 'online-adjustment-transfer'])
                                    <li class="{{ request()->is('admin/transfer*') || request()->is('admin/online-transfer') || request()->is('admin/online-transfer-adjustment')  ? 'active' : '' }}">
                                        <a class="dropmenu" href="#"> <i class="fa fa-retweet"></i>
                                            <span class="text">Transfers </span><span class="chevron closed"></span> </a>
                                        <ul style="{{ request()->is('admin/transfer*') || request()->is('admin/online-transfer') || request()->is('admin/online-transfer-adjustment') ? 'display: block' : 'display: none' }}">

                                            @can('online-transfer-list')
                                                <li id="" class="{{ request()->is('admin/online-transfer') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.transfer.online-transfer') }}"> <i class="fa fa-list-ul"></i>
                                                        <span class="text">Online Transfer</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('online-adjustment-transfer')
                                                <li id="" class="{{ request()->is('admin/online-transfer-adjustment') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.transfer.online-transfer-adjustment') }}"> <i class="fa fa-list-ul"></i>
                                                        <span class="text">Online Adjustment Transfer</span>
                                                    </a>
                                                </li>
                                            @endcan
                                            @can('transfer-list')
                                                <li id="" class="{{ request()->is('admin/transfer') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.transfer.index') }}"> <i class="fa fa-list-ul"></i>
                                                        <span class="text">List Transfer</span>
                                                    </a>
                                                </li>
                                            @endcan

                                            @can('transfer-create')
                                                <li id="" class="{{ request()->is('admin/transfer/create') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.transfer.create') }}"> <i
                                                            class="fa fa-plus-circle"></i>
                                                        <span class="text">Add Transfer </span>
                                                    </a>
                                                </li>
                                            @endcan


                                        </ul>
                                    </li>
                                @endcanany
                                @endhasanyrole

                                @hasanyrole('SuperAdmin')
                                <li
                                    class="{{ request()->is('admin/sales/list') || request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) || request()->is('admin/sales/create') || request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) || request()->is('admin/pos*') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/send_parcel/*') || request()->is('admin/people/resellers-payment') || request()->is('admin/people/resellers/all-details/' . Request::segment(5)) ? 'active' : '' }} ">
                                    <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                                        <span class="text">Sales</span><span class="chevron closed"></span> </a>
                                    <ul
                                        style="{{ request()->is('admin/sales/list') || request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) || request()->is('admin/sales/create') || request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) || request()->is('admin/pos*') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/send_parcel/*') || request()->is('admin/people/resellers-payment') || request()->is('admin/people/resellers/all-details/' . Request::segment(5)) ? 'display: block' : 'display: none' }}">
                                        <li id=""
                                            class="{{ request()->is('admin/sales/list')|| request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.sales.index') }}"> <i class="fa fa-list"></i> <span
                                                    class="text">List Sales</span> </a>
                                        </li>
                                        <li id="" class="{{ request()->is('admin/sales/create') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.sales.create') }}"> <i
                                                    class="fa fa-plus-circle"></i>
                                                <span class="text">Add Sale</span> </a>
                                        </li>
                                        <li id=""
                                            class="{{ request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.customers-payment.index') }}"> <i
                                                    class="fa fa-money"></i> <span class="text">Customer Payments</span> </a>
                                        </li>
                                           <li id=""
                                            class="{{ request()->is('admin/people/resellers-payment') || request()->is('admin/people/resellers/all-details/' . Request::segment(5)) ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.resellers-payment.index') }}"> <i
                                                    class="fa fa-money"></i> <span class="text">Reseller Payments</span> </a>
                                        </li>
                                        <li id=""
                                            class="{{ request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/send_parcel/*') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.sales.redx-settlement.index') }}"> <i
                                                    class="fa fa-ship"></i> <span class="text">Redx Settlement</span> </a>
                                        </li>
                                        <li class="{{ request()->is('admin/pos/list') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.pos.index') }}"> <i class="fa fa-heart"></i> <span
                                                    class="text">
                                    POS Sales</span> </a>
                                        </li>

                                        {{-- <li id="sales_sale_by_csv">
                                            <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                                    class="text"> Add Sale by CSV</span> </a>
                                        </li> --}}

                                        {{-- <li id="sales_gift_cards" class="{{ request()->is('admin/sales/giftcard') ? 'active' : '' }}">
                                            <a class="submenu" href="{{ route('admin.sales.giftcard') }}"> <i
                                                    class="fa fa-gift"></i> <span class="text"> List Gift Cards</span> </a>
                                        </li> --}}

                                    </ul>
                                </li>
                                @else
                                    @canany(['sales-list', 'sales-create', 'customers-payment-list', 'customers-payment-create',
                                        'customers-payment-edit', 'customers-payment-delete', 'pos-list', 'pos-create', 'pos-edit', 'pos-delete'])
                                        <li
                                            class="{{ request()->is('admin/sales/list') || request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) || request()->is('admin/sales/create') || request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) || request()->is('admin/pos*') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/send_parcel/*') || request()->is('admin/people/resellers-payment') ? 'active' : '' }} ">
                                            <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                                                <span class="text">Sales</span><span class="chevron closed"></span> </a>
                                            <ul
                                                style="{{ request()->is('admin/sales/list') || request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) || request()->is('admin/sales/create') || request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) || request()->is('admin/pos*') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/send_parcel/*') || request()->is('admin/people/resellers-payment') ? 'display: block' : 'display: none' }}">

                                                @can('sales-list')
                                                    <li id=""
                                                        class="{{ request()->is('admin/sales/list')|| request()->is('admin/sales/resellersales/' . Request::segment(4)) || request()->is('admin/sales/warehouse/' . Request::segment(4)) || request()->is('admin/sales/view/' . Request::segment(4)) || request()->is('admin/people/customer/all-details/' . Request::segment(5)) ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.sales.index') }}"> <i class="fa fa-list"></i>
                                                            <span class="text">List Sales</span> </a>
                                                    </li>
                                                @endcan

                                                @can('sales-create')
                                                    <li id="" class="{{ request()->is('admin/sales/create') ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.sales.create') }}"> <i
                                                                class="fa fa-plus-circle"></i>
                                                            <span class="text">Add Sale</span> </a>
                                                    </li>
                                                @endcan


                                                @can('customers-payment-list')
                                                    <li id=""
                                                        class="{{ request()->is('admin/people/customers-payment') || request()->is('admin/people/customer/all-details/' . Request::segment(5)) ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.customers-payment.index') }}"> <i
                                                                class="fa fa-money"></i> <span class="text">Customer Payments</span> </a>
                                                    </li>
                                                @endcan
                                                   @can('resellers-payment-list')
                                                     <li id=""
                                                        class="{{ request()->is('admin/people/resellers-payment') || request()->is('admin/people/resellers/all-details/' . Request::segment(5)) ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.resellers-payment.index') }}"> <i
                                                                class="fa fa-money"></i> <span class="text">Reseller Payments</span> </a>
                                                    </li>
                                                @endcan
                                                @can('redx-settlement')
                                                    <li class="{{ request()->is('admin/sales/redx-settlement') || request()->is('admin/sales/redx-settlement/create') || request()->is('admin/sales/send_parcel/*') ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.sales.redx-settlement.index') }}"> <i
                                                                    class="fa fa-ship"></i> <span class="text">Redx Settlement</span> </a>
                                                    </li>
                                                @endcan
                                                @can('pos-list')
                                                    <li class="{{ request()->is('admin/pos/list') ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.pos.index') }}"> <i class="fa fa-heart"></i> <span
                                                                class="text">
                                            POS Sales</span> </a>
                                                    </li>
                                                @endcan
                                                {{-- <li id="sales_sale_by_csv">
                                                <a class="submenu" href="#"> <i class="fa fa-plus-circle"></i> <span
                                                        class="text"> Add Sale by CSV</span> </a>
                                            </li> --}}

                                                {{-- <li id="sales_gift_cards" class="{{ request()->is('admin/sales/giftcard') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.sales.giftcard') }}"> <i
                                                        class="fa fa-gift"></i> <span class="text"> List Gift Cards</span> </a>
                                            </li> --}}

                                            </ul>
                                        </li>
                                    @endcanany
                                    @endhasanyrole
                                    @hasanyrole('SuperAdmin')
                                    <li
                                        class="{{ request()->is('admin/returns*') || request()->is('admin/sales/return/invoice') || request()->is('admin/return-product') || request()->is('admin/sales/customer-refunds*') ? 'active' : '' }}">
                                        <a class="dropmenu" href="#"> <i class="fa fa-random"></i>
                                            <span class="text">Sales Returns </span>
                                            <span class="chevron closed"></span> </a>
                                        <ul
                                            style="{{ request()->is('admin/returns*') || request()->is('admin/sales/return/invoice') || request()->is('admin/return-product') || request()->is('admin/sales/customer-refunds*') ? 'display: block' : 'display: none' }}">
                                            <li id="" class="{{ request()->is('admin/returns') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.returns.index') }}"> <i
                                                        class="fa fa-random"></i><span class="text">List Returns</span> </a>
                                            </li>
                                            <li id="" class="{{ request()->is('admin/sales/return/invoice') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.sales.return.invoice') }}"> <i
                                                        class="fa fa-plus-circle"></i><span class="text">Invoice Return</span> </a>
                                            </li>
                                            <li id="" class="{{ request()->is('admin/sales/customer-refunds*') ? 'active' : '' }}">
                                                <a class="submenu" href="{{ route('admin.sales.customer_refunds.index') }}"> <i
                                                        class="fa fa-undo"></i><span class="text">Customer Refunds</span> </a>
                                            </li>
                                        </ul>
                                    </li>
                                    @else
                                        @canany(['customer-refunds-list','customer-refunds-create','returns-list','returns-create'])
                                            <li
                                                class="{{ request()->is('admin/returns*') || request()->is('admin/sales/return/invoice') || request()->is('admin/return-product') || request()->is('admin/sales/customer-refunds*') ? 'active' : '' }}">
                                                <a class="dropmenu" href="#"> <i class="fa fa-random"></i>
                                                    <span class="text">Sales Returns </span>
                                                    <span class="chevron closed"></span> </a>
                                                <ul
                                                    style="{{ request()->is('admin/returns*') || request()->is('admin/sales/return/invoice') || request()->is('admin/return-product') || request()->is('admin/sales/customer-refunds*') ? 'display: block' : 'display: none' }}">

                                                    @can('returns-list')
                                                        <li id="" class="{{ request()->is('admin/returns') ? 'active' : '' }}">
                                                             <a class="submenu" href="{{ route('admin.returns.index') }}"> <i
                                                                    class="fa fa-random"></i><span class="text">List Returns</span> </a>
                                                        </li>
                                                    @endcan
                                                    @can('returns-create')
                                                        <li id="" class="{{ request()->is('admin/sales/return/invoice') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.sales.return.invoice') }}"> <i
                                                                    class="fa fa-plus-circle"></i><span class="text">Invoice Return</span> </a>
                                                        </li>
                                                    @endcan
                                                    @canany(['customer-refunds-list','returns-list'])
                                                        <li id="" class="{{ request()->is('admin/sales/customer-refunds*') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.sales.customer_refunds.index') }}"> <i
                                                                    class="fa fa-undo"></i><span class="text">Customer Refunds</span> </a>
                                                        </li>
                                                    @endcanany
                                                </ul>
                                            </li>
                                        @endcanany
                                        @endhasanyrole

                                        @hasanyrole('SuperAdmin')
                                        <li class="{{ request()->is('admin/delivery*') ? 'active' : '' }}">
                                            <a class="dropmenu" href="#"> <i class="fa fa-truck"></i>
                                                <span class="text">Deliveries</span><span class="chevron closed"></span> </a>
                                            <ul style="{{ request()->is('admin/delivery*') ? 'display: block' : 'display: none' }}">
                                                <li id="" class="{{ request()->is('admin/delivery') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.delivery.index') }}"><i class="fa fa-truck"></i>
                                                        <span class="text">List Delivery</span> </a>
                                                </li>
                                                <li id="" class="{{ request()->is('admin/delivery/create') ? 'active' : '' }}">
                                                    <a class="submenu" href="{{ route('admin.delivery.create') }}"><i
                                                            class="fa fa-plus-circle"></i>
                                                        <span class="text">Add Delivery</span> </a>
                                                </li>
                                            </ul>
                                        </li>
                                        @else
                                            @canAny(['delivery-list', 'delivery-create'])
                                                <li class="{{ request()->is('admin/delivery*') ? 'active' : '' }}">
                                                    <a class="dropmenu" href="#"> <i class="fa fa-truck"></i>
                                                        <span class="text">Deliveries</span><span class="chevron closed"></span> </a>
                                                    <ul style="{{ request()->is('admin/delivery*') ? 'display: block' : 'display: none' }}">

                                                        @can('delivery-list')
                                                            <li id="" class="{{ request()->is('admin/delivery') ? 'active' : '' }}">
                                                                <a class="submenu" href="{{ route('admin.delivery.index') }}"><i class="fa fa-truck"></i>
                                                                    <span class="text">List Delivery</span> </a>
                                                            </li>
                                                        @endcan

                                                        @can('delivery-create')
                                                            <li id="" class="{{ request()->is('admin/delivery/create') ? 'active' : '' }}">
                                                                <a class="submenu" href="{{ route('admin.delivery.create') }}"><i
                                                                        class="fa fa-plus-circle"></i>
                                                                    <span class="text">Add Delivery</span> </a>
                                                            </li>
                                                        @endcan
                                                    </ul>
                                                </li>
                                            @endcanany
                                            @endhasanyrole



                                            @hasanyrole('SuperAdmin')
                                            <li class="{{ request()->is('admin/quotations*') ? 'active' : '' }}">
                                                <a class="dropmenu" href="#"> <i class="fa fa-heart-o"></i>
                                                    <span class="text">Quotations</span>
                                                    <span class="chevron closed"></span> </a>
                                                <ul style="{{ request()->is('admin/quotations*') ? 'display: block' : 'display: none' }}">
                                                    <li id="" class="{{ request()->is('admin/quotations') ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.quotations.index') }}">
                                                            <i class="fa fa-list-ul"></i> <span class="text">List Quotations</span>
                                                        </a>
                                                    </li>
                                                    <li id="" class="{{ request()->is('admin/quotations/create') ? 'active' : '' }}">
                                                        <a class="submenu" href="{{ route('admin.quotations.create') }}">
                                                            <i class="fa fa-plus-circle"></i> <span class="text">Add Quotation</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </li>
                                            @else
                                                @canany(['quotations-list', 'quotations-create'])
                                                    <li class="{{ request()->is('admin/quotations*') ? 'active' : '' }}">
                                                        <a class="dropmenu" href="#"> <i class="fa fa-heart-o"></i>
                                                            <span class="text">Quotations</span>
                                                            <span class="chevron closed"></span> </a>
                                                        <ul style="{{ request()->is('admin/quotations*') ? 'display: block' : 'display: none' }}">

                                                            @can('quotations-list')
                                                                <li id="" class="{{ request()->is('admin/quotations') ? 'active' : '' }}">
                                                                    <a class="submenu" href="{{ route('admin.quotations.index') }}"> <i
                                                                            class="fa fa-list-ul"></i> <span class="text">List Quotations</span> </a>
                                                                </li>
                                                            @endcan

                                                            @can('quotations-create')
                                                                <li id="" class="{{ request()->is('admin/quotations/create') ? 'active' : '' }}">
                                                                    <a class="submenu" href="{{ route('admin.quotations.create') }}"> <i
                                                                            class="fa fa-plus-circle"></i> <span class="text">Add Quotation</span> </a>
                                                                </li>
                                                            @endcan

                                                        </ul>
                                                    </li>
                                                @endcanany
                                                @endhasanyrole

                                                @hasanyrole('SuperAdmin')
                                                <li
                                                    class="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/suppliers') || request()->is('admin/people/customer-points*') || request()->is('admin/people/resellers*') ? 'active' : '' }}">
                                                    <a class="dropmenu" href="#"> <i class="fa fa-users"></i>
                                                        <span class="text">People</span><span class="chevron closed"></span> </a>
                                                    <ul
                                                        style="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/suppliers') || request()->is('admin/people/customer-points*') || request()->is('admin/people/resellers*') ? 'display: block' : 'display: none' }}">

                                                        <li id="" class="{{ request()->is('admin/people/users*') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.users.index') }}"> <i
                                                                    class="fa fa-users"></i><span class="text">List Users</span> </a>
                                                        </li>

                                                        <li id="" class="{{ request()->is('admin/people/users/create') ? 'active' : '' }}">
                                                            <a class="submenu" href="#" data-toggle="modal" data-target="#modalAddUserForm"> <i
                                                                    class="fa fa-user-plus"></i><span class="text">Add User</span> </a>
                                                        </li>

                                                        <li id=""
                                                            class="{{ request()->is('admin/people/roles') || request()->is('admin/people/roles/' . Request::segment(4) . '/edit') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.roles.index') }}"> <i
                                                                    class="fa fa-users"></i><span class="text">List Roles</span> </a>
                                                        </li>



                                                        <li id="" class="{{ request()->is('admin/people/roles/create') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.roles.create') }}"> <i
                                                                    class="fa fa-user-plus"></i><span class="text">Add Roles</span> </a>
                                                        </li>


                                                        {{-- <li id="billers_index">
                                                        <a class="submenu" href="#"> <i class="fa fa-users"></i><span class="text"> List Billers</span> </a>
                                                    </li>
                                                    <li id="billers_index">
                                                        <a class="submenu" href="#" data-toggle="modal" data-target="#myModal"> <i class="fa fa-plus-circle"></i><span class="text"> Add Biller</span> </a>
                                                    </li> --}}

                                                        <li id="" class="{{ request()->is('admin/people/customers*') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.customers.index') }}"> <i
                                                                    class="fa fa-users"></i><span class="text">List Customers</span> </a>
                                                        </li>



                                                        <li id="" class="{{ request()->is('admin/customers/add') ? 'active' : '' }}">
                                                            <a class="submenu" href="admin/customers/add" data-toggle="modal"
                                                               data-target="#modalmenuCustomerADD"> <i class="fa fa-plus-circle"></i><span
                                                                    class="text">Add Customer</span> </a>
                                                        </li>

                                                        <li id="" class="{{ request()->is('admin/people/customer-points*') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.customers.points') }}"> <i
                                                                    class="fa fa-plus-circle"></i><span class="text">Customer Points</span> </a>
                                                        </li>


                                                        <li id="" class="{{ request()->is('admin/people/resellers*') && !request()->is('admin/people/resellers/notices-tracking*') && !in_array(request('tab'), ['deactivated', 'deactivated_stores'], true) ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.resellers.index') }}"> <i
                                                                    class="fa fa-users"></i><span class="text">List resellers</span> </a>
                                                        </li>

                                                        <li id="" class="{{ request()->is('admin/people/resellers*') && !request()->is('admin/people/resellers/notices-tracking*') && in_array(request('tab'), ['deactivated', 'deactivated_stores'], true) ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.resellers.index', ['tab' => 'deactivated']) }}"> <i
                                                                    class="fa fa-user-times"></i><span class="text">Deactivated Resellers & Stores</span> </a>
                                                        </li>

                                                        <li id="" class="{{ request()->is('admin/people/resellers/notices-tracking*') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.resellers.notices_tracking') }}"> <i
                                                                    class="fa fa-bell"></i><span class="text">Reseller Notice Tracking</span> </a>
                                                        </li>


                                                        <li id="" class="{{ request()->is('admin/resellers/add') ? 'active' : '' }}">
                                                            <a class="submenu" href="admin/resellers/add" data-toggle="modal"
                                                               data-target="#modalmenuResellerADD"> <i class="fa fa-plus-circle"></i><span
                                                                    class="text">Add resellers</span> </a>
                                                        </li>


                                                        <li id="" class="{{ request()->is('admin/people/suppliers') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.suppliers.index') }}"> <i
                                                                    class="fa fa-users"></i><span class="text">List Suppliers</span> </a>
                                                        </li>



                                                        <li id="">
                                                            <a class="submenu" href="{{ request()->is('admin/suppliers/add') ? 'active' : '' }}"
                                                               data-toggle="modal" data-target="#addSuplliermenuModalForm"> <i
                                                                    class="fa fa-plus-circle"></i><span class="text">Add Supplier</span> </a>
                                                        </li>


                                                    </ul>
                                                </li>
                                                @else
                                                    @canany(['user-list', 'user-create', 'role-list', 'role-create', 'customers-list', 'customers-create',
                                                        'customer-points', 'resellers-list', 'resellers-create', 'suppliers-list', 'suppliers-create'])
                                                        <li
                                                            class="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/resellers') || request()->is('admin/people/suppliers') || request()->is('admin/people/customer-points*') ? 'active' : '' }}">
                                                            <a class="dropmenu" href="#"> <i class="fa fa-users"></i>
                                                                <span class="text">People</span><span class="chevron closed"></span> </a>
                                                            <ul
                                                                style="{{ request()->is('admin/people/users*') || request()->is('admin/people/roles*') || request()->is('admin/people/customers') || request()->is('admin/people/resellers*') || request()->is('admin/people/suppliers') || request()->is('admin/people/customer-points*') ? 'display: block' : 'display: none' }}">

                                                                @can('user-list')
                                                                    <li id="" class="{{ request()->is('admin/people/users*') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.users.index') }}"> <i
                                                                                class="fa fa-users"></i><span class="text">List Users</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('user-create')
                                                                    <li id="" class="{{ request()->is('admin/people/users/create') ? 'active' : '' }}">
                                                                        <a class="submenu" href="#" data-toggle="modal" data-target="#modalAddUserForm"> <i
                                                                                class="fa fa-user-plus"></i><span class="text">Add User</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('role-list')
                                                                    <li id=""
                                                                        class="{{ request()->is('admin/people/roles') || request()->is('admin/people/roles/' . Request::segment(4) . '/edit') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.roles.index') }}"> <i
                                                                                class="fa fa-users"></i><span class="text">List Roles</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('role-create')
                                                                    <li id="" class="{{ request()->is('admin/people/roles/create') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.roles.create') }}"> <i
                                                                                class="fa fa-user-plus"></i><span class="text">Add Roles</span> </a>
                                                                    </li>
                                                                @endcan

                                                                {{-- <li id="billers_index">
                                                            <a class="submenu" href="#"> <i class="fa fa-users"></i><span class="text"> List Billers</span> </a>
                                                        </li>
                                                        <li id="billers_index">
                                                            <a class="submenu" href="#" data-toggle="modal" data-target="#myModal"> <i class="fa fa-plus-circle"></i><span class="text"> Add Biller</span> </a>
                                                        </li> --}}
                                                                @can('customers-list')
                                                                    <li id="" class="{{ request()->is('admin/people/customers*') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.customers.index') }}"> <i
                                                                                class="fa fa-users"></i><span class="text">List Customers</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('customers-create')
                                                                    <li id="" class="{{ request()->is('admin/customers/add') ? 'active' : '' }}">
                                                                        <a class="submenu" href="admin/customers/add" data-toggle="modal"
                                                                           data-target="#modalmenuCustomerADD"> <i class="fa fa-plus-circle"></i><span
                                                                                class="text">Add Customer</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('customer-points')
                                                                    <li id="" class="{{ request()->is('admin/people/customer-points*') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.customers.points') }}"> <i
                                                                                class="fa fa-plus-circle"></i><span class="text">Customer Points</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('resellers-list')
                                                                    <li id="" class="{{ request()->is('admin/people/resellers*') && !request()->is('admin/people/resellers/notices-tracking*') && !in_array(request('tab'), ['deactivated', 'deactivated_stores'], true) ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.resellers.index') }}"> <i
                                                                                class="fa fa-users"></i><span class="text">List Resellers</span> </a>
                                                                    </li>
                                                                    <li id="" class="{{ request()->is('admin/people/resellers*') && !request()->is('admin/people/resellers/notices-tracking*') && in_array(request('tab'), ['deactivated', 'deactivated_stores'], true) ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.resellers.index', ['tab' => 'deactivated']) }}"> <i
                                                                                class="fa fa-user-times"></i><span class="text">Deactivated Resellers & Stores</span> </a>
                                                                    </li>
                                                                    <li id="" class="{{ request()->is('admin/people/resellers/notices-tracking*') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.resellers.notices_tracking') }}"> <i
                                                                                class="fa fa-bell"></i><span class="text">Reseller Notice Tracking</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('resellers-create')
                                                                    <li id="" class="{{ request()->is('admin/resellers/add') ? 'active' : '' }}">
                                                                        <a class="submenu" href="admin/resellers/add" data-toggle="modal"
                                                                           data-target="#modalmenuResellerADD"> <i class="fa fa-plus-circle"></i><span
                                                                                class="text">Add Reseller</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('suppliers-list')
                                                                    <li id="" class="{{ request()->is('admin/people/suppliers') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.suppliers.index') }}"> <i
                                                                                class="fa fa-users"></i><span class="text">List Suppliers</span> </a>
                                                                    </li>
                                                                @endcan

                                                                @can('suppliers-create')
                                                                    <li id="">
                                                                        <a class="submenu" href="{{ request()->is('admin/suppliers/add') ? 'active' : '' }}"
                                                                           data-toggle="modal" data-target="#addSuplliermenuModalForm"> <i
                                                                                class="fa fa-plus-circle"></i><span class="text">Add Supplier</span> </a>
                                                                    </li>
                                                                @endcan
                                                            </ul>
                                                        </li>
                                                    @endcanany
                                                    @endhasanyrole

                                                    {{-- @hasanyrole('SuperAdmin')
                                                        <li class="mm_notifications {{ request()->is('admin/notifications') ? 'active' : '' }}">
                                                            <a class="submenu" href="{{ route('admin.notifications.index') }}"> <i
                                                                    class="fa fa-info-circle"></i>
                                                                    <span class="text">Notifications</span> </a>
                                                        </li>
                                                    @else
                                                    @endhasanyrole --}}

                                                    {{-- @hasanyrole('SuperAdmin')
                                                        <li class="mm_calendar">
                                                            <a class="submenu" href="#"> <i class="fa fa-calendar"></i>
                                                                <span class="text">Calendar</span> </a>
                                                        </li>
                                                    @else
                                                    @endhasanyrole --}}

                                                    @hasanyrole('SuperAdmin')
                                                    <li class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                                                        <a class="dropmenu " href=""> <i class="fa fa-cog fa-spin"></i>
                                                            <span class="text">Settings </span> <span class="chevron opened"></span>
                                                        </a>
                                                        <ul style="{{ request()->is('admin/settings*') ? 'display: block' : 'display: none' }}">

                                                            <li id="" class="{{ request()->is('admin/settings/coupon') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.coupon.index') }}"> <i class="fa fa-tag"></i>
                                                                    <span class="text">Coupon</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/promo') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.promo.index') }}"> <i class="fa fa-bullhorn"></i><span
                                                                        class="text">Promos</span> </a>
                                                            </li>
                                                            {{-- <li id="pos_settings">
                                                                <a href=""> <i class="fa fa-th-large"></i><span class="text">POS Settings</span>
                                                                </a>
                                                            </li> --}}
                                                            {{-- <li id="pos_printers">
                                                                <a href="#"> <i class="fa fa-print"></i><span class="text"> List Printers</span>
                                                                </a>
                                                            </li> --}}
                                                            {{-- <li id="pos_add_printer">
                                                                <a href="#"> <i class="fa fa-plus-circle"></i><span class="text"> Add Printer</span>
                                                                </a>
                                                            </li> --}}
                                                            {{-- <li id="system_settings_change_logo"
                                                                class="{{ request()->is('admin/settings/logo') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.logo.index') }}"> <i class="fa fa-upload"></i><span
                                                                        class="text"> Change Logo</span> </a>
                                                            </li>
                                                            <li id="system_settings_currencies"
                                                                class="{{ request()->is('admin/settings/currencies') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.currencies.index') }}"> <i class="fa fa-money"></i><span
                                                                        class="text"> Currencies</span> </a>
                                                            </li>
                                                            <li id="system_settings_customer_groups"
                                                                class="{{ request()->is('admin/settings/customer_groups') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.customer_groups.index') }}"> <i class="fa fa-chain"></i><span
                                                                        class="text"> Customer Groups</span> </a>
                                                            </li> --}}
                                                            {{-- <li id="system_settings_price_groups">
                                                                <a href="#"> <i class="fa fa-dollar"></i><span class="text"> Price Groups</span>
                                                                </a>
                                                            </li> --}}
                                                            <li id="" class="{{ request()->is('admin/settings/brands') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.brands.index') }}"> <i class="fa fa-th-list"></i><span
                                                                        class="text">Brands</span> </a>
                                                            </li>

                                                            <li
                                                                class="{{ request()->is('admin/settings/categories') || request()->is('admin/settings/category/slider-list') || request()->is('admin/settings/category/promo-list') || request()->is('admin/settings/category/special') || request()->is('admin/settings/category/home') || request()->is('admin/settings/category/bulk-import') ? 'active' : '' }}">
                                                                <a class="dropmenu" href="#"> <i class="fa fa-folder-open"></i> <span
                                                                        class="text">Categories</span> <span class="chevron closed"></span>
                                                                </a>
                                                                <ul
                                                                    style="{{ request()->is('admin/settings/categories') || request()->is('admin/settings/category/slider-list') || request()->is('admin/settings/category/promo-list') || request()->is('admin/settings/category/special') || request()->is('admin/settings/category/home') || request()->is('admin/settings/category/bulk-import') ? 'display: block' : 'display: none' }}">

                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/categories') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.categories.index') }}"> <i
                                                                                class="fa fa-folder-open"></i><span class="text">All Categories</span> </a>
                                                                    </li>
                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/category/slider-list') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.category.slider_list') }}"> <i
                                                                                class="fa fa-image"></i><span class="text">Slider Categories</span>
                                                                        </a>
                                                                    </li>
                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/category/promo-list') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.category.promo_list') }}"> <i
                                                                                class="fa fa-bullhorn"></i><span class="text">Promo Categories</span>
                                                                        </a>
                                                                    </li>

                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/category/special') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.category.special') }}"> <i class="fa fa-star"></i><span
                                                                                class="text">Special Categories</span>
                                                                        </a>
                                                                    </li>
                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/category/home') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.category.home') }}"> <i class="fa fa-home"></i><span
                                                                                class="text">Home View Categories</span> </a>
                                                                    </li>
                                                                      <li id=""
                                                                        class="{{ request()->is('admin/settings/category/bulk-import') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.category.bulk_import') }}"> <i class="fa fa-upload"></i><span
                                                                                class="text">Bulk Category Import</span> </a>
                                                                    </li>
                                                                </ul>
                                                            </li>
                                                            {{-- <li class="{{ request()->is('admin/settings/expense_categories') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.expense_categories.index') }}"> <i
                                                                        class="fa fa-folder-open"></i><span class="text">Expense Categories</span>
                                                                </a>
                                                            </li> --}}
                                                            <li id="" class="{{ request()->is('admin/settings/productcolor') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.productcolor.index') }}"> <i class="fa fa-paint-brush"></i><span
                                                                        class="text">Colors</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/productsize') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.productsize.index') }}"> <i class="fa fa-expand"></i><span
                                                                        class="text">Size</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/units') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.units.index') }}"> <i class="fa fa-wrench"></i><span
                                                                        class="text">Units</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/packetsize') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.packetsize.index') }}"> <i class="fa fa-expand"></i><span
                                                                        class="text">Packet Size</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/generics*') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.generics.index') }}"> <i class="fa fa-flask"></i><span
                                                                        class="text">Generics</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/product_forms*') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.product_forms.index') }}"> <i class="fa fa-cubes"></i><span
                                                                        class="text">Product Forms</span> </a>
                                                            </li>


                                                            {{-- <li id="system_settings_variants">
                                                                <a href="admin/system_settings/variants"> <i class="fa fa-tags"></i><span
                                                                        class="text"> Variants</span> </a>
                                                            </li> --}}
                                                            <li id="" class="{{ request()->is('admin/settings/tax') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.tax.index') }}"> <i class="fa fa-usd"></i>
                                                                    <span class="text">Tax Rates</span> </a>
                                                            </li>
                                                            <li id="" class="{{ request()->is('admin/settings/warehouses') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.warehouses.index') }}"> <i class="fa fa-building-o"></i><span
                                                                        class="text">Warehouses</span> </a>
                                                            </li>
                                                            <li class="">
                                                                <a class="dropmenu" href="#"> <i class="fa fa-globe fa-spin fa-3x fa-fw"></i> <span
                                                                        class="text">Location </span> <span class="chevron closed"></span>
                                                                </a>
                                                                <ul
                                                                    style="{{ request()->is('admin/settings') || request()->is('admin/settings/divisions') || request()->is('admin/settings/districts') || request()->is('admin/settings/areas') ? 'display: block' : 'display: none' }}">

                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/divisions') ? 'active' : '' }}">
                                                                        <a class="submenu " href="{{ route('admin.divisions.index') }}"> <i
                                                                                class="fa fa-location-arrow"></i> <span class="text">Division</span>
                                                                        </a>
                                                                    </li>
                                                                    <li id=""
                                                                        class="{{ request()->is('admin/settings/districts') ? 'active' : '' }}">
                                                                        <a class="submenu" href="{{ route('admin.districts.index') }}"> <i
                                                                                class="fa fa-map-marker"></i> <span class="text">District</span>
                                                                        </a>
                                                                    </li>
                                                                    <li id="" class="{{ request()->is('admin/settings/areas') ? 'active' : '' }}">
                                                                        <a class="submenu " href="{{ route('admin.areas.index') }}"> <i
                                                                                class="fa fa-street-view"></i> <span class="text">Area</span> </a>
                                                                    </li>

                                                                </ul>
                                                            </li>
                                                            {{-- <li id="system_settings_email_templates">
                                                                <a href="admin/system_settings/email_templates"> <i class="fa fa-envelope"></i><span
                                                                        class="text"> Email Templates</span> </a>
                                                            </li> --}}
                                                            {{-- <li id="system_settings_user_groups">
                                                                <a href="admin/system_settings/user_groups"> <i class="fa fa-key"></i><span
                                                                        class="text"> Group Permissions</span> </a>
                                                            </li> --}}
                                                            {{-- <li id="site_logs_index">
                                                                <a href="admin/site_logs"> <i class="fa fa-file-text"></i><span class="text"> Site
                                                                        Logs</span> </a>
                                                            </li> --}}
                                                            <li id=""
                                                                class="{{ request()->is('admin/settings/sitesettings') || request()->is('admin/settings/sitesettings_details/' . Request::segment(4)) ? 'active' : '' }}">
                                                                <a href="{{ route('admin.sitesettings.index') }}"> <i class="fa fa-cogs"></i><span
                                                                        class="text">Site Settings</span> </a>
                                                            </li>
                                                            <li id=""
                                                                class="{{ request()->is('admin/settings/system_settings') ? 'active' : '' }}">
                                                                <a href="{{ route('admin.system_settings') }}"> <i class="fa fa-cogs"></i><span
                                                                        class="text">System Settings</span> </a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    @else
                                                        @canany(['coupon-list', 'promo-list', 'brands-list', 'categories-list', 'slider-categories-list',
                                                            'promo-categories-list', 'special-categories-list', 'home-categories-list', 'bulk-category-import', 'color-list',
                                                            'product-size-list', 'units-list', 'packet-size-list', 'generics-list', 'product-forms-list', 'tax-list', 'warehouses-list', 'divisions-list',
                                                            'districts-list', 'areas-list', 'sitesettings-list', 'sitesettings-edit', 'system_settings-list', 'system_settings-edit'])
                                                            <li class="{{ request()->is('admin/settings*') ? 'active' : '' }}">
                                                                <a class="dropmenu " href=""> <i class="fa fa-cog fa-spin"></i>
                                                                    <span class="text">Settings </span> <span class="chevron opened"></span>
                                                                </a>
                                                                <ul style="{{ request()->is('admin/settings*') ? 'display: block' : 'display: none' }}">

                                                                    @can('coupon-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/coupon') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.coupon.index') }}"> <i class="fa fa-tag"></i>
                                                                                <span class="text">Coupon</span> </a>
                                                                        </li>
                                                                    @endcan
                                                                    @can('promo-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/promo') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.promo.index') }}"> <i class="fa fa-bullhorn"></i><span
                                                                                    class="text">Promos</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    {{-- <li id="pos_settings">
                                                                    <a href=""> <i class="fa fa-th-large"></i><span class="text">POS Settings</span>
                                                                    </a>
                                                                </li> --}}
                                                                    {{-- <li id="pos_printers">
                                                                    <a href="#"> <i class="fa fa-print"></i><span class="text"> List Printers</span>
                                                                    </a>
                                                                </li> --}}
                                                                    {{-- <li id="pos_add_printer">
                                                                    <a href="#"> <i class="fa fa-plus-circle"></i><span class="text"> Add Printer</span>
                                                                    </a>
                                                                </li> --}}
                                                                    {{-- <li id="system_settings_change_logo"
                                                                    class="{{ request()->is('admin/settings/logo') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.logo.index') }}"> <i class="fa fa-upload"></i><span
                                                                            class="text"> Change Logo</span> </a>
                                                                </li>
                                                                <li id="system_settings_currencies"
                                                                    class="{{ request()->is('admin/settings/currencies') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.currencies.index') }}"> <i class="fa fa-money"></i><span
                                                                            class="text"> Currencies</span> </a>
                                                                </li>
                                                                <li id="system_settings_customer_groups"
                                                                    class="{{ request()->is('admin/settings/customer_groups') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.customer_groups.index') }}"> <i class="fa fa-chain"></i><span
                                                                            class="text"> Customer Groups</span> </a>
                                                                </li> --}}
                                                                    {{-- <li id="system_settings_price_groups">
                                                                    <a href="#"> <i class="fa fa-dollar"></i><span class="text"> Price Groups</span>
                                                                    </a>
                                                                </li> --}}
                                                                    @can('brands-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/brands') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.brands.index') }}"> <i class="fa fa-th-list"></i><span
                                                                                    class="text">Brands</span> </a>
                                                                        </li>
                                                                    @endcan


                                                                    @canany(['categories-list', 'slider-categories-list', 'promo-categories-list',
                                                                        'special-categories-list', 'home-categories-list', 'bulk-category-import'])
                                                                        <li
                                                                            class="{{ request()->is('admin/settings/categories') || request()->is('admin/settings/category/slider-list') || request()->is('admin/settings/category/promo-list') || request()->is('admin/settings/category/special') || request()->is('admin/settings/category/home') || request()->is('admin/settings/category/bulk-import') ? 'active' : '' }}">
                                                                            <a class="dropmenu" href="#"> <i class="fa fa-folder-open"></i> <span
                                                                                    class="text">Categories</span> <span class="chevron closed"></span>
                                                                            </a>
                                                                            <ul
                                                                                style="{{ request()->is('admin/settings/categories') || request()->is('admin/settings/category/slider-list') || request()->is('admin/settings/category/promo-list') || request()->is('admin/settings/category/special') || request()->is('admin/settings/category/home') || request()->is('admin/settings/category/bulk-import') ? 'display: block' : 'display: none' }}">
                                                                                @can('categories-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/categories') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.categories.index') }}"> <i
                                                                                                class="fa fa-folder-open"></i><span class="text">All Categories</span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('slider-categories-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/category/slider-list') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.category.slider_list') }}"> <i
                                                                                                class="fa fa-image"></i><span class="text">Slider Categories</span>
                                                                                        </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('promo-categories-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/category/promo-list') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.category.promo_list') }}"> <i
                                                                                                class="fa fa-bullhorn"></i><span class="text"> Promo Categories</span>
                                                                                        </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('special-categories-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/category/special') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.category.special') }}"> <i class="fa fa-star"></i><span
                                                                                                class="text">Special Categories</span>
                                                                                        </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('home-categories-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/category/home') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.category.home') }}"> <i class="fa fa-home"></i><span
                                                                                                class="text">Home View Categories</span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('bulk-category-import')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/category/bulk-import') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.category.bulk_import') }}"> <i class="fa fa-upload"></i><span
                                                                                                class="text">Bulk Category Import</span> </a>
                                                                                    </li>
                                                                                @endcan

                                                                            </ul>
                                                                        </li>
                                                                    @endcanany
                                                                    {{-- <li class="{{ request()->is('admin/settings/expense_categories') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.expense_categories.index') }}"> <i
                                                                            class="fa fa-folder-open"></i><span class="text">Expense Categories</span>
                                                                    </a>
                                                                </li> --}}
                                                                    @can('color-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/productcolor') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.productcolor.index') }}"> <i class="fa fa-paint-brush"></i><span
                                                                                    class="text">Colors</span> </a>
                                                                        </li>
                                                                    @endcan
                                                                    @can('product-size-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/productsize') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.productsize.index') }}"> <i class="fa fa-expand"></i><span
                                                                                    class="text">Size</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    @can('units-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/units') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.units.index') }}"> <i class="fa fa-wrench"></i><span
                                                                                    class="text">Units</span> </a>
                                                                        </li>
                                                                    @endcan
                                                                    @can('packet-size-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/packetsize') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.packetsize.index') }}"> <i class="fa fa-expand"></i><span
                                                                                    class="text">Packet Size</span> </a>
                                                                        </li>
                                                                    @endcan
                                                                    @can('generics-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/generics*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.generics.index') }}"> <i class="fa fa-flask"></i><span
                                                                                    class="text">Generics</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    @can('product-forms-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/product_forms*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.product_forms.index') }}"> <i class="fa fa-cubes"></i><span
                                                                                    class="text">Product Forms</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    {{-- <li id="system_settings_variants">
                                                                    <a href="admin/system_settings/variants"> <i class="fa fa-tags"></i><span
                                                                            class="text"> Variants</span> </a>
                                                                </li> --}}
                                                                    @can('tax-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/tax') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.tax.index') }}"> <i class="fa fa-usd"></i>
                                                                                <span class="text">Tax Rates</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    @can('warehouses-list')
                                                                        <li id="" class="{{ request()->is('admin/settings/warehouses') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.warehouses.index') }}"> <i class="fa fa-building-o"></i><span
                                                                                    class="text">Warehouses</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    @canany(['divisions-list', 'districts-list', 'areas-list'])
                                                                        <li class="">
                                                                            <a class="dropmenu" href="#"> <i class="fa fa-globe fa-spin fa-3x fa-fw"></i> <span
                                                                                    class="text">Location </span> <span class="chevron closed"></span>
                                                                            </a>
                                                                            <ul
                                                                                style="{{ request()->is('admin/settings') || request()->is('admin/settings/divisions') || request()->is('admin/settings/districts') || request()->is('admin/settings/areas') ? 'display: block' : 'display: none' }}">
                                                                                @can('divisions-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/divisions') ? 'active' : '' }}">
                                                                                        <a class="submenu " href="{{ route('admin.divisions.index') }}"> <i
                                                                                                class="fa fa-location-arrow"></i> <span class="text">Division</span>
                                                                                        </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('districts-list')
                                                                                    <li id=""
                                                                                        class="{{ request()->is('admin/settings/districts') ? 'active' : '' }}">
                                                                                        <a class="submenu" href="{{ route('admin.districts.index') }}"> <i
                                                                                                class="fa fa-map-marker"></i> <span class="text">District</span>
                                                                                        </a>
                                                                                    </li>
                                                                                @endcan

                                                                                @can('areas-list')
                                                                                    <li id="" class="{{ request()->is('admin/settings/areas') ? 'active' : '' }}">
                                                                                        <a class="submenu " href="{{ route('admin.areas.index') }}"> <i
                                                                                                class="fa fa-street-view"></i> <span class="text">Area</span> </a>
                                                                                    </li>
                                                                                @endcan

                                                                            </ul>
                                                                        </li>
                                                                    @endcanany
                                                                    {{-- <li id="system_settings_email_templates">
                                                                    <a href="admin/system_settings/email_templates"> <i class="fa fa-envelope"></i><span
                                                                            class="text"> Email Templates</span> </a>
                                                                </li> --}}
                                                                    {{-- <li id="system_settings_user_groups">
                                                                    <a href="admin/system_settings/user_groups"> <i class="fa fa-key"></i><span
                                                                            class="text"> Group Permissions</span> </a>
                                                                </li> --}}
                                                                    {{-- <li id="site_logs_index">
                                                                    <a href="admin/site_logs"> <i class="fa fa-file-text"></i><span class="text"> Site
                                                                            Logs</span> </a>
                                                                </li> --}}
                                                                    @can('sitesettings-list')
                                                                        <li id=""
                                                                            class="{{ request()->is('admin/settings/sitesettings') || request()->is('admin/settings/sitesettings_details/' . Request::segment(4)) ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.sitesettings.index') }}"> <i class="fa fa-cogs"></i><span
                                                                                    class="text">Site Settings</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                    @can('system_settings-list')
                                                                        <li id=""
                                                                            class="{{ request()->is('admin/settings/system_settings') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.system_settings') }}"> <i class="fa fa-cogs"></i><span
                                                                                    class="text">System Settings</span> </a>
                                                                        </li>
                                                                    @endcan

                                                                </ul>
                                                            </li>
                                                        @endcanany
                                                        @endhasanyrole

                                                        @hasanyrole('SuperAdmin')
                                                        <li
                                                            class="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'active' : '' }}">
                                                            <a class="dropmenu" href="#"><i class="fa fa-university"></i><span
                                                                    class="text">Accounts</span> <span class="chevron closed"></span> </a>
                                                            <ul
                                                                style="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'display: block' : 'display: none' }}">
                                                                <li id="" class="{{ request()->is('admin/chart_acounts*') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.chart_acounts.index') }}"> <i class="fa fa-line-chart"></i><span
                                                                            class="text">Chart of Accounts</span> </a>
                                                                </li>
                                                                <li id="" class="{{ request()->is('admin/income*') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.income.index') }}"> <i class="fa fa-usd"></i><span
                                                                            class="text">Income</span> </a>
                                                                </li>
                                                                <li id="" class="{{ request()->is('admin/expense*') ? 'active' : '' }}">
                                                                    <a href="{{ route('admin.expense.index') }}"> <i class="fa fa-usd"></i><span
                                                                            class="text">Expense</span> </a>
                                                                </li>
                                                            </ul>
                                                        </li>
                                                        @else
                                                            @canany(['chart_acounts-list', 'income-list', 'expense-list'])
                                                                <li
                                                                    class="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'active' : '' }}">
                                                                    <a class="dropmenu" href="#"><i class="fa fa-university"></i><span
                                                                            class="text">Accounts</span> <span class="chevron closed"></span> </a>
                                                                    <ul
                                                                        style="{{ request()->is('admin/chart_acounts*') || request()->is('admin/income*') || request()->is('admin/expense*') ? 'display: block' : 'display: none' }}">

                                                                        @can('chart_acounts-list')
                                                                            <li id="" class="{{ request()->is('admin/chart_acounts*') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.chart_acounts.index') }}"> <i class="fa fa-line-chart"></i><span
                                                                                        class="text">Chart of Accounts</span> </a>
                                                                            </li>
                                                                        @endcan

                                                                        @can('income-list')
                                                                            <li id="" class="{{ request()->is('admin/income*') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.income.index') }}"> <i class="fa fa-usd"></i><span
                                                                                        class="text">Income</span> </a>
                                                                            </li>
                                                                        @endcan

                                                                        @can('expense-list')
                                                                            <li id="" class="{{ request()->is('admin/expense*') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.expense.index') }}"> <i class="fa fa-usd"></i><span
                                                                                        class="text">Expense</span> </a>
                                                                            </li>
                                                                        @endcan

                                                                    </ul>
                                                                </li>
                                                            @endcanany
                                                            @endhasanyrole

                                                            @hasanyrole('SuperAdmin')
                                                            <li class="{{ request()->is('admin/report*') ? 'active' : '' }}">
                                                                <a class="dropmenu" href="#"> <i class="fa fa-bar-chart-o"></i>
                                                                    <span class="text">Reports </span> <span class="chevron closed"></span> </a>
                                                                <ul style="{{ request()->is('admin/report*') ? 'display: block' : 'display: none' }}">


                                                                    <li
                                                                        class="{{ request()->is('admin/report/inventory*') || request()->is('admin/report/low_inventory') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-arrows-alt"></i> <span
                                                                                class="text">Inventory Reports </span> <span class="chevron closed"></span>
                                                                        </a>
                                                                        <ul
                                                                            style="{{ request()->is('admin/report/inventory') || request()->is('admin/report/low_inventory') ? 'display: block' : 'display: none' }}">
                                                                            <li id=""
                                                                                class="{{ request()->is('admin/report/inventory*') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.inventory.index') }}"> <i class="fa fa-anchor"></i>
                                                                                    <span class="text">Inventory Summery</span>
                                                                                </a>
                                                                            </li>
                                                                            <li id=""
                                                                                class="{{ request()->is('admin/report/low_inventory') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.report.low.inventory') }}"> <i
                                                                                        class="fa fa-balance-scale"></i>
                                                                                    <span class="text">Low Inventory</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>

                                                                    <li
                                                                        class="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') || request()->is('admin/report/balance') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-line-chart"></i> <span
                                                                                class="text">Balance Reports </span> <span class="chevron closed"></span>
                                                                        </a>
                                                                        <ul
                                                                            style="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') || request()->is('admin/report/balance') ? 'display: block' : 'display: none' }}">

                                                                            <li class="{{ request()->is('admin/report/income') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.income') }}"> <i
                                                                                        class="fa fa-usd"></i> <span class="text">Income</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="{{ request()->is('admin/report/expense') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.expense') }}"> <i
                                                                                        class="fa fa-usd"></i> <span class="text">Expense</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="{{ request()->is('admin/report/balance') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.balance') }}"> <i
                                                                                        class="fa fa-file-text-o"></i> <span class="text">Total Balance
                                            report</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>

                                                                    <li
                                                                        class="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                                                                            <span class="text">Purchase Reports </span><span class="chevron closed"></span>
                                                                        </a>
                                                                        <ul
                                                                            style="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'display: block' : 'display: none' }}">

                                                                            <li class="{{ request()->is('admin/report/purchase-report') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report') }}"> <i
                                                                                        class="fa fa-star"></i><span class="text">Report By Purchase</span>
                                                                                </a>
                                                                            </li>
                                                                            <li
                                                                                class="{{ request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_product') }}"> <i
                                                                                        class="fa fa-asterisk fa-spin fa-3x fa-fw"></i><span class="text">Report By
                                            Product</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="{{ request()->is('admin/report/purchase-report-by-item') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_item') }}"> <i
                                                                                        class="fa fa-shekel fa-3x fa-fw"></i><span class="text">Report By
                                            Item</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>
                                                                    <li class="{{ request()->is('admin/report/transfers-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.transfers_report') }}"> <i class="fa fa-exchange"></i><span
                                                                                class="text"> Transfers Report</span> </a>

                                                                    </li>
                                                                    <li
                                                                        class="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                                                                            <span class="text">Sales Reports </span> <span class="chevron closed"></span>
                                                                        </a>
                                                                        <ul
                                                                            style="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'display: block' : 'display: none' }}">

                                                                            <li class="{{ request()->is('admin/report/sales-report') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.sale_report') }}"> <i
                                                                                        class="fa fa-heart"></i> <span class="text">Report By Sale</span>
                                                                                </a>
                                                                            </li>
                                                                            <li
                                                                                class="{{ request()->is('admin/report/sale-report-by-all-product') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.report_product') }}"> <i
                                                                                        class="fa fa-shekel fa-3x fa-fw"></i> <span class="text">Report By
                                            Product</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="{{ request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.item_report') }}"> <i
                                                                                        class="fa fa-asterisk fa-spin fa-3x fa-fw"></i> <span class="text">Report By
                                            Item</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>
                                                                    {{-- <li id="reports_index">
                                                                        <a href="#"> <i class="fa fa-bars"></i><span class="text"> Overview Chart</span>
                                                                        </a>
                                                                    </li>
                                                                    <li id="reports_warehouse_stock">
                                                                        <a href="admin/reports/warehouse_stock"> <i class="fa fa-building"></i><span
                                                                                class="text"> Warehouse Stock Chart</span> </a>
                                                                    </li>
                                                                    <li id="reports_best_sellers">
                                                                        <a href="admin/reports/best_sellers"> <i class="fa fa-line-chart"></i><span
                                                                                class="text"> Best Sellers</span> </a>
                                                                    </li>
                                                                    <li id="reports_register">
                                                                        <a href="admin/reports/register"> <i class="fa fa-th-large"></i><span class="text">
                                                                                Register Report</span> </a>
                                                                    </li> --}}
                                                                    <li class="{{ request()->is('admin/report/product-quantity-alerts') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.product_quantity_alerts') }}"> <i
                                                                                class="fa fa-bar-chart-o"></i>
                                                                            <span class="text">Product Quantity Alerts</span></a>
                                                                    </li>
                                                                    <li class="{{ request()->is('admin/report/product-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.product_report') }}"> <i class="fa fa-barcode"></i>
                                                                            <span class="text">Products Report</span> </a>
                                                                    </li>
                                                                    <li class="{{ request()->is('admin/report/adjustment-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.adjustment_report') }}"> <i class="fa fa-filter"></i><span
                                                                                class="text"> Adjustments Report</span> </a>
                                                                    </li>
                                                                    <li class="{{ request()->is('admin/report/category-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.category_report') }}"> <i class="fa fa-folder-open"></i>
                                                                            <span class="text">Categories Report</span> </a>
                                                                    </li>
                                                                    <li
                                                                        class="{{ request()->is('admin/report/brand-report') || request()->is('admin/report/brand-product-report') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-cubes"></i>
                                                                            <span class="text">Brands Report </span> <span class="chevron closed"></span>
                                                                        </a>
                                                                        <ul
                                                                            style="{{ request()->is('admin/report/brand-report') || request()->is('admin/report/brand-product-report') ? 'display: block' : 'display: none' }}">
                                                                            <li class="{{ request()->is('admin/report/brand-report') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.brand_report') }}"> <i
                                                                                        class="fa fa-cubes"></i> <span class="text">Brand Wise Report</span>
                                                                                </a>
                                                                            </li>
                                                                            <li class="{{ request()->is('admin/report/brand-product-report') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.report.brand_product_report') }}"> <i
                                                                                        class="fa fa-barcode"></i> <span class="text">Products Wise Report</span>
                                                                                </a>
                                                                            </li>
                                                                        </ul>
                                                                    </li>

                                                                    {{-- <li id="reports_daily_sales">
                                                                        <a href="admin/reports/daily_sales"> <i class="fa fa-calendar"></i><span
                                                                                class="text"> Daily Sales</span> </a>
                                                                    </li>
                                                                    <li id="reports_monthly_sales">
                                                                        <a href="admin/reports/monthly_sales"> <i class="fa fa-calendar"></i><span
                                                                                class="text"> Monthly Sales</span> </a>
                                                                    </li>
                                                                    <li id="reports_sales">
                                                                        <a href="admin/reports/sales"> <i class="fa fa-heart"></i><span class="text">
                                                                                Sales Report</span> </a>
                                                                    </li> --}}

                                                                    {{-- <li id="reports_payments">
                                                                        <a href="admin/reports/payments"> <i class="fa fa-money"></i><span class="text">
                                                                                Payments Report</span> </a>
                                                                    </li>
                                                                    <li id="reports_tax">
                                                                        <a href="admin/reports/tax"> <i class="fa fa-area-chart"></i><span class="text"> Tax
                                                                                Report</span> </a>
                                                                    </li>
                                                                    <li id="reports_profit_loss">
                                                                        <a href="admin/reports/profit_loss"> <i class="fa fa-money"></i><span
                                                                                class="text"> Profit and/or Loss</span> </a>
                                                                    </li> --}}

                                                                    {{-- <li id="reports_daily_purchases">
                                                                        <a href="admin/reports/daily_purchases"> <i class="fa fa-calendar"></i><span
                                                                                class="text"> Daily Purchases</span> </a>
                                                                    </li>
                                                                    <li id="reports_monthly_purchases">
                                                                        <a href="admin/reports/monthly_purchases"> <i class="fa fa-calendar"></i><span
                                                                                class="text"> Monthly Purchases</span> </a>
                                                                    </li>
                                                                    <li id="reports_purchases">
                                                                        <a href="admin/reports/purchases"> <i class="fa fa-star"></i><span class="text">
                                                                                Purchases Report</span> </a>
                                                                    </li> --}}

                                                                    <li class="{{ request()->is('admin/report/customer-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.customer_report') }}"> <i class="fa fa-users"></i>
                                                                            <span class="text">Customers Report</span> </a>
                                                                    </li>
                                                                    <li class="{{ request()->is('admin/report/supplier-report') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.report.supplier_report') }}"> <i class="fa fa-users"></i>
                                                                            <span class="text">Suppliers Report</span> </a>
                                                                    </li>
                                                                    {{-- <li class="{{ request()->is('admin/report/staff-report') ? 'active' : '' }}">
                                                                        <a href="{{route('admin.report.staff_report')}}"> <i class="fa fa-users"></i><span class="text">
                                                                                Staff Report</span> </a>
                                                                    </li> --}}

                                                                </ul>
                                                            </li>
                                                            @else
                                                                @canany(['inventory-summary', 'low-inventory', 'income', 'expense', 'total-balance', 'report-by-purchase',
                                                                    'report-by-product', 'report-by-item', 'transfer-report', 'report-by-sale', 'sale-report-by-product',
                                                                    'sale-report-by-item', 'product-quantity-alert', 'product-reports', 'adjustments-report', 'categories-report',
                                                                    'brands-report', 'customer-report', 'supplier-report'])
                                                                    <li class="{{ request()->is('admin/report*') ? 'active' : '' }}">
                                                                        <a class="dropmenu" href="#"> <i class="fa fa-bar-chart-o"></i>
                                                                            <span class="text">Reports </span> <span class="chevron closed"></span> </a>
                                                                        <ul style="{{ request()->is('admin/report*') ? 'display: block' : 'display: none' }}">
                                                                            @canany(['inventory-summary', 'low-inventory'])
                                                                                <li
                                                                                    class="{{ request()->is('admin/report/inventory*') || request()->is('admin/report/low_inventory') ? 'active' : '' }}">
                                                                                    <a class="dropmenu" href="#"> <i class="fa fa-arrows-alt"></i> <span
                                                                                            class="text">Inventory Reports </span> <span class="chevron closed"></span>
                                                                                    </a>
                                                                                    <ul
                                                                                        style="{{ request()->is('admin/report/inventory') || request()->is('admin/report/low_inventory') ? 'display: block' : 'display: none' }}">
                                                                                        @can('inventory-summary')
                                                                                            <li id=""
                                                                                                class="{{ request()->is('admin/report/inventory*') ? 'active' : '' }}">
                                                                                                <a href="{{ route('admin.inventory.index') }}"> <i class="fa fa-anchor"></i>
                                                                                                    <span class="text">Inventory Summery</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('low-inventory')
                                                                                            <li id=""
                                                                                                class="{{ request()->is('admin/report/low_inventory') ? 'active' : '' }}">
                                                                                                <a href="{{ route('admin.report.low.inventory') }}"> <i
                                                                                                        class="fa fa-balance-scale"></i>
                                                                                                    <span class="text">Low Inventory</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                    </ul>
                                                                                </li>
                                                                            @endcanany
                                                                            @canany(['income', 'expense', 'total-balance'])
                                                                                <li
                                                                                    class="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') || request()->is('admin/report/balance') ? 'active' : '' }}">
                                                                                    <a class="dropmenu" href="#"> <i class="fa fa-line-chart"></i> <span
                                                                                            class="text">Balance Reports </span> <span class="chevron closed"></span>
                                                                                    </a>
                                                                                    <ul
                                                                                        style="{{ request()->is('admin/report/income') || request()->is('admin/report/expense') || request()->is('admin/report/balance') ? 'display: block' : 'display: none' }}">
                                                                                        @can('income')
                                                                                            <li class="{{ request()->is('admin/report/income') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.income') }}"> <i
                                                                                                        class="fa fa-usd"></i> <span class="text">Income</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('expense')
                                                                                            <li class="{{ request()->is('admin/report/expense') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.expense') }}"> <i
                                                                                                        class="fa fa-usd"></i> <span class="text">Expense</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('total-balance')
                                                                                            <li class="{{ request()->is('admin/report/balance') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.balance') }}"> <i
                                                                                                        class="fa fa-file-text-o"></i> <span class="text">Total Balance
                                                        report</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                    </ul>
                                                                                </li>
                                                                            @endcanany
                                                                            @canany(['report-by-purchase', 'report-by-product', 'report-by-item'])
                                                                                <li
                                                                                    class="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                                                                                    <a class="dropmenu" href="#"> <i class="fa fa-star"></i>
                                                                                        <span class="text">Purchase Reports </span><span class="chevron closed"></span>
                                                                                    </a>
                                                                                    <ul
                                                                                        style="{{ request()->is('admin/report/purchase-report') || request()->is('admin/report/purchase-report-by-item') || request()->is('admin/report/purchase-report-by-all-product') ? 'display: block' : 'display: none' }}">

                                                                                        @can('report-by-purchase')
                                                                                            <li class="{{ request()->is('admin/report/purchase-report') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report') }}"> <i
                                                                                                        class="fa fa-star"></i><span class="text">Report By Purchase</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('report-by-product')
                                                                                            <li
                                                                                                class="{{ request()->is('admin/report/purchase-report-by-all-product') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_product') }}">
                                                                                                    <i class="fa fa-asterisk fa-spin fa-3x fa-fw"></i><span class="text">Report By
                                                        Product</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('report-by-item')
                                                                                            <li class="{{ request()->is('admin/report/purchase-report-by-item') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.purchase_report_by_item') }}"> <i
                                                                                                        class="fa fa-shekel fa-3x fa-fw"></i><span class="text">Report By
                                                        Item</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                    </ul>
                                                                                </li>
                                                                            @endcanany
                                                                            @can('transfer-report')
                                                                                <li class="{{ request()->is('admin/report/transfers-report') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.transfers_report') }}"> <i
                                                                                            class="fa fa-exchange"></i><span class="text"> Transfers Report</span> </a>

                                                                                </li>
                                                                            @endcan
                                                                            @canany(['report-by-sale', 'report-by-product', 'report-by-item'])
                                                                                <li
                                                                                    class="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                                                                                    <a class="dropmenu" href="#"> <i class="fa fa-heart"></i>
                                                                                        <span class="text">Sales Reports </span> <span class="chevron closed"></span>
                                                                                    </a>
                                                                                    <ul
                                                                                        style="{{ request()->is('admin/report/sales-report') || request()->is('admin/report/sale-report-by-all-product') || request()->is('admin/report/sale-item-report') ? 'display: block' : 'display: none' }}">

                                                                                        @can('report-by-sale')
                                                                                            <li class="{{ request()->is('admin/report/sales-report') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.sale_report') }}"> <i
                                                                                                        class="fa fa-heart"></i> <span class="text">Report By Sale</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('sale-report-by-product')
                                                                                            <li
                                                                                                class="{{ request()->is('admin/report/sale-report-by-all-product') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.report_product') }}"> <i
                                                                                                        class="fa fa-shekel fa-3x fa-fw"></i> <span class="text">Report By
                                                        Product</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                        @can('sale-report-by-item')
                                                                                            <li class="{{ request()->is('admin/report/sale-item-report') ? 'active' : '' }}">
                                                                                                <a class="submenu" href="{{ route('admin.report.item_report') }}"> <i
                                                                                                        class="fa fa-asterisk fa-spin fa-3x fa-fw"></i> <span class="text">Report
                                                        By Item</span>
                                                                                                </a>
                                                                                            </li>
                                                                                        @endcan
                                                                                    </ul>
                                                                                </li>
                                                                            @endcanany
                                                                            @can('product-quantity-alert')
                                                                                <li class="{{ request()->is('admin/report/product-quantity-alerts') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.product_quantity_alerts') }}"> <i
                                                                                            class="fa fa-bar-chart-o"></i>
                                                                                        <span class="text">Product Quantity Alerts</span></a>
                                                                                </li>
                                                                            @endcan
                                                                            @can('product-reports')
                                                                                <li>
                                                                                    <a href="{{ route('admin.report.product_report') }}"> <i class="fa fa-barcode"></i>
                                                                                        <span class="text">Products Report</span> </a>
                                                                                </li>
                                                                            @endcan
                                                                            @can('adjustments-report')
                                                                                <li class="{{ request()->is('admin/report/adjustment-report') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.adjustment_report') }}"> <i class="fa fa-filter"></i><span
                                                                                            class="text"> Adjustments Report</span> </a>
                                                                                </li>
                                                                            @endcan
                                                                            @can('categories-report')
                                                                                <li class="{{ request()->is('admin/report/category-report') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.category_report') }}"> <i class="fa fa-folder-open"></i>
                                                                                        <span class="text">Categories Report</span> </a>
                                                                                </li>
                                                                            @endcan
                                                                            @can('brands-report')
                                                                                <li
                                                                                    class="{{ request()->is('admin/report/brand-report') || request()->is('admin/report/brand-product-report') ? 'active' : '' }}">
                                                                                    <a class="dropmenu" href="#"> <i class="fa fa-cubes"></i>
                                                                                        <span class="text">Brands Report </span> <span class="chevron closed"></span>
                                                                                    </a>
                                                                                    <ul
                                                                                        style="{{ request()->is('admin/report/brand-report') || request()->is('admin/report/brand-product-report') ? 'display: block' : 'display: none' }}">
                                                                                        <li class="{{ request()->is('admin/report/brand-report') ? 'active' : '' }}">
                                                                                            <a class="submenu" href="{{ route('admin.report.brand_report') }}"> <i
                                                                                                    class="fa fa-cubes"></i> <span class="text">Brand Wise Report</span>
                                                                                            </a>
                                                                                        </li>
                                                                                        <li class="{{ request()->is('admin/report/brand-product-report') ? 'active' : '' }}">
                                                                                            <a class="submenu" href="{{ route('admin.report.brand_product_report') }}"> <i
                                                                                                    class="fa fa-barcode"></i> <span class="text">Products Wise Report</span>
                                                                                            </a>
                                                                                        </li>
                                                                                    </ul>
                                                                                </li>
                                                                            @endcan
                                                                            @can('customer-report')
                                                                                <li class="{{ request()->is('admin/report/customer-report') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.customer_report') }}"> <i class="fa fa-users"></i>
                                                                                        <span class="text">Customers Report</span> </a>
                                                                                </li>
                                                                            @endcan
                                                                            @can('supplier-report')
                                                                                <li class="{{ request()->is('admin/report/supplier-report') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.report.supplier_report') }}"> <i class="fa fa-users"></i>
                                                                                        <span class="text">Suppliers Report</span> </a>
                                                                                </li>
                                                                            @endcan
                                                                            {{-- <li id="reports_index">
                                                                            <a href="#"> <i class="fa fa-bars"></i><span class="text"> Overview Chart</span>
                                                                            </a>
                                                                        </li>
                                                                        <li id="reports_warehouse_stock">
                                                                            <a href="admin/reports/warehouse_stock"> <i class="fa fa-building"></i><span
                                                                                    class="text"> Warehouse Stock Chart</span> </a>
                                                                        </li>
                                                                        <li id="reports_best_sellers">
                                                                            <a href="admin/reports/best_sellers"> <i class="fa fa-line-chart"></i><span
                                                                                    class="text"> Best Sellers</span> </a>
                                                                        </li>
                                                                        <li id="reports_register">
                                                                            <a href="admin/reports/register"> <i class="fa fa-th-large"></i><span class="text">
                                                                                    Register Report</span> </a>
                                                                        </li> --}}
                                                                            {{-- <li class="{{ request()->is('admin/report/product-quantity-alerts') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.product_quantity_alerts') }}"> <i
                                                                                    class="fa fa-bar-chart-o"></i>
                                                                                <span class="text">Product Quantity Alerts</span></a>
                                                                        </li>
                                                                        <li class="{{ request()->is('admin/report/product-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.product_report') }}"> <i class="fa fa-barcode"></i>
                                                                                <span class="text">Products Report</span> </a>
                                                                        </li>
                                                                        <li class="{{ request()->is('admin/report/adjustment-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.adjustment_report') }}"> <i class="fa fa-filter"></i><span
                                                                                    class="text"> Adjustments Report</span> </a>
                                                                        </li>
                                                                        <li class="{{ request()->is('admin/report/category-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.category_report') }}"> <i class="fa fa-folder-open"></i>
                                                                                <span class="text">Categories Report</span> </a>
                                                                        </li>
                                                                        <li class="{{ request()->is('admin/report/brand-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.brand_report') }}"> <i class="fa fa-cubes"></i>
                                                                                <span class="text">Brands Report</span> </a>
                                                                        </li> --}}


                                                                            {{-- <li id="reports_daily_sales">
                                                                            <a href="admin/reports/daily_sales"> <i class="fa fa-calendar"></i><span
                                                                                    class="text"> Daily Sales</span> </a>
                                                                        </li>
                                                                        <li id="reports_monthly_sales">
                                                                            <a href="admin/reports/monthly_sales"> <i class="fa fa-calendar"></i><span
                                                                                    class="text"> Monthly Sales</span> </a>
                                                                        </li>
                                                                        <li id="reports_sales">
                                                                            <a href="admin/reports/sales"> <i class="fa fa-heart"></i><span class="text">
                                                                                    Sales Report</span> </a>
                                                                        </li> --}}

                                                                            {{-- <li id="reports_payments">
                                                                            <a href="admin/reports/payments"> <i class="fa fa-money"></i><span class="text">
                                                                                    Payments Report</span> </a>
                                                                        </li>
                                                                        <li id="reports_tax">
                                                                            <a href="admin/reports/tax"> <i class="fa fa-area-chart"></i><span class="text"> Tax
                                                                                    Report</span> </a>
                                                                        </li>
                                                                        <li id="reports_profit_loss">
                                                                            <a href="admin/reports/profit_loss"> <i class="fa fa-money"></i><span
                                                                                    class="text"> Profit and/or Loss</span> </a>
                                                                        </li> --}}

                                                                            {{-- <li id="reports_daily_purchases">
                                                                            <a href="admin/reports/daily_purchases"> <i class="fa fa-calendar"></i><span
                                                                                    class="text"> Daily Purchases</span> </a>
                                                                        </li>
                                                                        <li id="reports_monthly_purchases">
                                                                            <a href="admin/reports/monthly_purchases"> <i class="fa fa-calendar"></i><span
                                                                                    class="text"> Monthly Purchases</span> </a>
                                                                        </li>
                                                                        <li id="reports_purchases">
                                                                            <a href="admin/reports/purchases"> <i class="fa fa-star"></i><span class="text">
                                                                                    Purchases Report</span> </a>
                                                                        </li> --}}

                                                                            {{-- <li class="{{ request()->is('admin/report/customer-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.customer_report') }}"> <i class="fa fa-users"></i>
                                                                                <span class="text">Customers Report</span> </a>
                                                                        </li>
                                                                        <li class="{{ request()->is('admin/report/supplier-report') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.report.supplier_report') }}"> <i class="fa fa-users"></i>
                                                                                <span class="text">Suppliers Report</span> </a>
                                                                        </li> --}}
                                                                            {{-- <li class="{{ request()->is('admin/report/staff-report') ? 'active' : '' }}">
                                                                            <a href="{{route('admin.report.staff_report')}}"> <i class="fa fa-users"></i><span class="text">
                                                                                    Staff Report</span> </a>
                                                                        </li> --}}

                                                                        </ul>
                                                                    </li>
                                                                @endcanany
                                                                @endhasanyrole

                                                                @hasanyrole('SuperAdmin')
                                                                <li class="{{ request()->is('admin/frontend*') ? 'active' : '' }}">
                                                                    <a class="dropmenu" href="#"> <i class="fa fa-shopping-cart"></i>
                                                                        <span class="text">Front End </span> <span class="chevron closed"></span> </a>
                                                                    <ul style="{{ request()->is('admin/frontend*') ? 'display: block' : 'display: none' }}">
                                                                        {{-- <li id="shop_settings_index">
                                                                            <a href=""> <i class="fa fa-cog"></i><span class="text"> Shop Settings</span>
                                                                            </a>
                                                                        </li> --}}

                                                                        <li id="" class="{{ request()->is('admin/frontend/sliders') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.sliders.index') }}"> <i class="fa fa-sliders"></i>
                                                                                <span class="text">Slider Settings</span> </a>
                                                                        </li>
                                                                        <li id="" class="{{ request()->is('admin/frontend/blogs') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.blogs.index') }}"> <i class="fa fa-cogs"></i>
                                                                                <span class="text">Blog</span> </a>
                                                                        </li>
                                                                        <li id="" class="{{ request()->is('admin/frontend/eutube') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.eutube.index') }}"> <i class="fa fa-video-camera"></i>
                                                                                <span class="text">SuTube</span> </a>
                                                                        </li>
                                                                        <li id="shop_settings_index"
                                                                            class="{{ request()->is('admin/frontend/social_events') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.social_events.index') }}"> <i class="fa fa-cog"></i><span
                                                                                    class="text"> Social Events</span> </a>
                                                                        </li>
                                                                        <li id="pages" class="{{ request()->is('admin/frontend/page') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.page') }}"> <i class="fa fa-file"></i>
                                                                                <span class="text"> List Pages</span></a>
                                                                        </li>
                                                                        <li id="home_offers"
                                                                            class="{{ request()->is('admin/frontend/homeoffer*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.homeoffer.index') }}"> <i class="fa fa-file"></i>
                                                                                <span class="text"> Home Page Offers</span></a>
                                                                        </li>
                                                                        <li
                                                                            class="{{ request()->is('admin/frontend/campaign-offer*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.campaignoffer.index') }}"> <i class="fa fa-file-text-o"></i>
                                                                                <span class="text"> Campaign </span> </a>
                                                                        </li>
                                                                        <li
                                                                            class="{{ request()->is('admin/frontend/pop-up*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.pop-up.index') }}"> <i class="fa fa-file-text-o"></i>
                                                                                <span class="text"> PopUp </span> </a>
                                                                        </li>
                                                                        <li
                                                                            class="{{ request()->is('admin/frontend/special-offers*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.special-offers.index') }}"> <i class="fa fa-gift"></i>
                                                                                <span class="text"> Special Offers </span> </a>
                                                                        </li>
                                                                        <li
                                                                            class="{{ request()->is('admin/frontend/faqs*') ? 'active' : '' }}">
                                                                            <a href="{{ route('admin.faqs.index') }}"> <i class="fa fa-question-circle"></i>
                                                                                <span class="text"> FAQ </span> </a>
                                                                        </li>

                                                                    </ul>
                                                                </li>
                                                                @else
                                                                    @canany(['sliders-list', 'blogs-list', 'eutube-list', 'social_events-list', 'homeoffer-list',
                                                                        'pages-list', 'campaignoffer-list', 'pop-up-list', 'special-offers-list', 'faq-list'])
                                                                        <li class="{{ request()->is('admin/frontend*') ? 'active' : '' }}">
                                                                            <a class="dropmenu" href="#"> <i class="fa fa-shopping-cart"></i>
                                                                                <span class="text">Front End </span> <span class="chevron closed"></span> </a>
                                                                            <ul style="{{ request()->is('admin/frontend*') ? 'display: block' : 'display: none' }}">
                                                                                {{-- <li id="shop_settings_index">
                                                                                <a href=""> <i class="fa fa-cog"></i><span class="text"> Shop Settings</span>
                                                                                </a>
                                                                            </li> --}}
                                                                                @can('sliders-list')
                                                                                    <li id="" class="{{ request()->is('admin/frontend/sliders') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.sliders.index') }}"> <i class="fa fa-sliders"></i>
                                                                                            <span class="text">Slider Settings</span> </a>
                                                                                    </li>
                                                                                @endcan

                                                                                @can('blogs-list')
                                                                                    <li id="" class="{{ request()->is('admin/frontend/blogs') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.blogs.index') }}"> <i class="fa fa-cogs"></i>
                                                                                            <span class="text">Blog</span> </a>
                                                                                    </li>
                                                                                @endcan

                                                                                @can('eutube-list')
                                                                                    <li id="" class="{{ request()->is('admin/frontend/eutube') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.eutube.index') }}"> <i class="fa fa-video-camera"></i>
                                                                                            <span class="text">YouTube</span> </a>
                                                                                    </li>
                                                                                @endcan


                                                                                @can('social_events-list')
                                                                                    <li id="shop_settings_index"
                                                                                        class="{{ request()->is('admin/frontend/social_events') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.social_events.index') }}"> <i class="fa fa-cog"></i><span
                                                                                                class="text"> Social Events</span> </a>
                                                                                    </li>
                                                                                @endcan

                                                                                @can('pages-list')
                                                                                    <li id="pages" class="{{ request()->is('admin/frontend/page') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.page') }}"> <i class="fa fa-file"></i>
                                                                                            <span class="text"> List Pages</span></a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('homeoffer-list')
                                                                                    <li id="home_offers"
                                                                                        class="{{ request()->is('admin/frontend/homeoffer*') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.homeoffer.index') }}"> <i class="fa fa-file"></i>
                                                                                            <span class="text"> Home Page Offers</span></a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('campaignoffer-list')
                                                                                    <li
                                                                                        class="{{ request()->is('admin/frontend/campaign-offer*') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.campaignoffer.index') }}"> <i class="fa fa-file-text-o"></i>
                                                                                            <span class="text"> Campaign </span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('pop-up-list')
                                                                                    <li
                                                                                        class="{{ request()->is('admin/frontend/pop-up*') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.pop-up.index') }}"> <i class="fa fa-file-text-o"></i>
                                                                                            <span class="text"> PopUp </span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('special-offers-list')
                                                                                    <li
                                                                                        class="{{ request()->is('admin/frontend/special-offers*') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.special-offers.index') }}"> <i class="fa fa-gift"></i>
                                                                                            <span class="text"> Special Offers </span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                                @can('faq-list')
                                                                                    <li
                                                                                        class="{{ request()->is('admin/frontend/faqs*') ? 'active' : '' }}">
                                                                                        <a href="{{ route('admin.faqs.index') }}"> <i class="fa fa-question-circle"></i>
                                                                                            <span class="text"> FAQ </span> </a>
                                                                                    </li>
                                                                                @endcan
                                                                            </ul>
                                                                        </li>
                                                                    @endcanany
                                                                    @endhasanyrole

                                                                    @hasanyrole('SuperAdmin')
                                                                    <li class="{{ request()->is('admin/search-history') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.search.history') }}"> <i class="fa fa-history"></i>
                                                                            <span class="text">Search History</span> </a>

                                                                    </li>
                                                                    <li class="{{ request()->is('admin/reviews/list') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.reviews.index') }}"><i class="fa fa-comments-o" aria-hidden="true"></i>
                                                                            <span class="text">Reviews</span> </a>

                                                                    </li>
                                                                    <li class="{{ request()->is('admin/prescriptions*') ? 'active' : '' }}">
                                                                        <a href="{{ route('admin.prescriptions.index') }}"><i class="fa fa-file-text-o" aria-hidden="true"></i>
                                                                            <span class="text">Prescriptions</span> </a>

                                                                    </li>
                                                                    @else
                                                                        @can('search-history')
                                                                            <li class="{{ request()->is('admin/search-history') ? 'active' : '' }}">
                                                                                <a href="{{ route('admin.search.history') }}"> <i class="fa fa-history"></i>
                                                                                    <span class="text">Search History</span> </a>

                                                                            </li>
                                                                        @endcan
                                                                        @can('review-list')
                                                                            <li class="{{ request()->is('admin/reviews/list') ? 'active' : '' }}">
                                                                                <a class="submenu" href="{{ route('admin.reviews.index') }}">
                                                                                    <i class="fa fa-comments-o"></i> <span class="text">Reviews</span>
                                                                                </a>
                                                                            </li>
                                                                        @endcan
                                                                        <li class="{{ request()->is('admin/prescriptions*') ? 'active' : '' }}">
                                                                            <a class="submenu" href="{{ route('admin.prescriptions.index') }}">
                                                                                <i class="fa fa-file-text-o"></i> <span class="text">Prescriptions</span>
                                                                            </a>
                                                                        </li>
                                                                        @endhasanyrole

                                                                        @hasanyrole('Delivery-Man')
                                                                        <li
                                                                            class="{{ request()->is('admin/delivery_man*') || request()->is('admin/profile') ? 'active' : '' }}">
                                                                            <a class="dropmenu" href="#"> <i class="fa fa-shopping-cart"></i>
                                                                                <span class="text">Delivery </span> <span class="chevron closed"></span> </a>
                                                                            <ul
                                                                                style="{{ request()->is('admin/delivery_man*') || request()->is('admin/profile') ? 'display: block' : 'display: none' }}">
                                                                                <li id="" class="{{ request()->is('admin/delivery_man') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.delivery_man.index') }}"> <i class="fa fa-cog"></i>
                                                                                        <span class="text">Orders</span> </a>
                                                                                </li>
                                                                                <li id="" class="{{ request()->is('admin/profile') ? 'active' : '' }}">
                                                                                    <a href="{{ route('admin.delivery-man.profile') }}"> <i class="fa fa-user"></i>
                                                                                        <span class="text">My Profile</span> </a>
                                                                                </li>
                                                                            </ul>
                                                                        </li>
                                                                        @else
                                                                            @endhasanyrole

                {{-- AI. Shown by permission rather than by role, matching the
                     can: middleware the AI routes enforce, so a user only
                     sees what they may actually open. --}}
                @canany(['ai-skill-list', 'ai-text-generate', 'ai-cost-view', 'ai-provider-list'])
                <li class="{{ request()->is('admin/ai*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-magic"></i> <span class="text">AI
                        </span> <span class="chevron closed"></span> </a>
                    <ul style="{{ request()->is('admin/ai*') ? 'display: block' : 'display: none' }}">
                        @can('ai-text-generate')
                        <li id="" class="{{ request()->is('admin/ai/drafts*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.ai.drafts.index') }}"> <i class="fa fa-inbox"></i>
                                <span class="text">Drafts</span> </a>
                        </li>
                        @endcan
                        @can('ai-skill-list')
                        <li id="" class="{{ request()->is('admin/ai/skills*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.ai.skills.index') }}"> <i class="fa fa-lightbulb-o"></i>
                                <span class="text">Skills</span> </a>
                        </li>
                        @endcan
                        @can('ai-cost-view')
                        <li id="" class="{{ request()->is('admin/ai/usage*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.ai.usage.index') }}"> <i class="fa fa-bar-chart"></i>
                                <span class="text">Usage &amp; Cost</span> </a>
                        </li>
                        @endcan
                        @can('ai-provider-list')
                        <li id="" class="{{ request()->is('admin/ai/providers*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.ai.providers.index') }}"> <i class="fa fa-plug"></i>
                                <span class="text">Providers</span> </a>
                        </li>
                        @endcan
                    </ul>
                </li>
                @endcanany

                @canany(['daraz-view', 'daraz-manage'])
                <li class="{{ request()->is('admin/daraz*') ? 'active' : '' }}">
                    <a class="dropmenu" href="#"> <i class="fa fa-exchange"></i> <span class="text">Daraz Sync</span>
                        <span class="chevron {{ request()->is('admin/daraz*') ? 'opened' : 'closed' }}"></span> </a>
                    <ul style="{{ request()->is('admin/daraz*') ? 'display: block' : 'display: none' }}">
                        <li id="" class="{{ request()->is('admin/daraz') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.daraz.settings') }}"> <i class="fa fa-cogs"></i>
                                <span class="text">Settings &amp; Price %</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/daraz/categories*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.daraz.categories') }}"> <i class="fa fa-sitemap"></i>
                                <span class="text">Category Mapping</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/daraz/products*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.daraz.products') }}"> <i class="fa fa-cubes"></i>
                                <span class="text">Products Sync</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/daraz/orders*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.daraz.orders') }}"> <i class="fa fa-shopping-cart"></i>
                                <span class="text">Daraz Orders</span> </a>
                        </li>
                        <li id="" class="{{ request()->is('admin/daraz/logs*') ? 'active' : '' }}">
                            <a class="submenu" href="{{ route('admin.daraz.logs') }}"> <i class="fa fa-list-alt"></i>
                                <span class="text">Sync Logs</span> </a>
                        </li>
                    </ul>
                </li>
                @endcanany

                @can('activity-log-list')
                <li class="{{ request()->is('admin/activity-logs*') ? 'active' : '' }}">
                    <a href="{{ route('admin.activity-logs.index') }}">
                        <i class="fa fa-history"></i>
                        <span class="text">Activity Logs</span>
                    </a>
                </li>
                @endcan

        </ul>
    </div>
    <a href="#" id="main-menu-act" class="full visible-md visible-lg"> <i
            class="fa fa-angle-double-left"></i>
    </a>
</div>
