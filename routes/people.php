<?php

use App\Http\Controllers\Customer\SearchCustomers;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerPaymentController;
use App\Http\Controllers\Payments\Customer\CustomerPaymentExportController;
use App\Http\Controllers\Customer\GetCustomersByWarehouse;
use App\Http\Controllers\ResellerController;
use App\Http\Controllers\ResellerPaymentController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SupplierPaymentController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/people', 'as' => 'admin.', 'middleware' => ['auth']], function () {


    //show permissions of a role
    Route::get('roles/permissions', [RoleController::class, 'permissions'])
        ->name('roles.permissions');

    Route::resource('roles', RoleController::class); /// for role

    Route::resource('users', UserController::class); /// for  user
    /// for change user status...
    Route::post('/user-status', [UserController::class, 'activeInactive'])
        ->name('user.status');

    Route::resource('suppliers', SupplierController::class);
    Route::get('store-from-purchase', [SupplierController::class, 'storeFromPurchase'])
        ->name('supplier.store_from_purchase');
    Route::get('edit-store-from-purchase/{id}', [SupplierController::class, 'editStoreFromPurchase'])
        ->name('purchase.edit_store_from_purchase');
    Route::post('update-store-from-purchase', [SupplierController::class, 'updateStoreFromPurchase'])
        ->name('purchase.update_store_from_purchase');

    Route::post('/supplier-status', [SupplierController::class, 'activeInactive'])
        ->name('supplier.status');

    Route::get('supplier-payment/export', [SupplierPaymentController::class, 'export'])->name('supplier-payment.export');
    Route::get('supplier-payment/pdf', [SupplierPaymentController::class, 'pdf'])->name('supplier-payment.pdf');

    Route::resource('supplier-payment', SupplierPaymentController::class);
    Route::get('supplier-payment/history/{id}', [SupplierPaymentController::class, 'paymentHistory'])->name('supplier-payment.history');

    Route::get('supplier/all-details/{id}', [SupplierController::class, 'getAllDetails'])
        ->name('supplier.details');
    Route::get('supplier/purchase-report', [SupplierController::class, 'purchaseReport'])
        ->name('supplier.purchase_report');
    Route::get('supplier/purchase-return-report', [SupplierController::class, 'purchaseReturnReport'])
        ->name('supplier.purchase_return_report');

    Route::get('supplier/purchase_report_pdf/{id}', [SupplierController::class, 'purchasePDF'])
        ->name('supplier_purchase_report_pdf.purchasePDF');
    Route::get('supplier/purchase_report_xlxs/{id}', [SupplierController::class, 'purchaseXLXS'])
        ->name('supplier_purchase_report_xlxs.purchasesXLXS');

    Route::get('supplier/return_report_pdf/{id}', [SupplierController::class, 'returnPDF'])
        ->name('supplier_return_report_pdf.returnPDF');
    Route::get('supplier/return_report_xlxs/{id}', [SupplierController::class, 'returnXLXS'])
        ->name('supplier_return_report_xlxs.returnXLXS');

    Route::get('supplier/balance_report_pdf/{id}', [SupplierController::class, 'balancePDF'])
        ->name('supplier_balance_report_pdf.returnPDF');
    Route::get('supplier/balance_report_xlxs/{id}', [SupplierController::class, 'balanceXLXS'])
        ->name('supplier_balance_report_xlxs.balanceXLXS');

    Route::get('supplier/payment_report_pdf/{id}', [SupplierController::class, 'paymentPDF'])
        ->name('supplier_payment_report_pdf.paymentPDF');
    Route::get('supplier/payment_report_xlxs/{id}', [SupplierController::class, 'paymentXLXS'])
        ->name('supplier_payment_report_xlxs.paymentXLXS');

   Route::get('supplier/payment/invoice/{id}', [SupplierController::class, 'paymentInvoice'])
        ->name('supplier.payment.invoice');

    // Supplier Payments edit and update
    Route::get('suppliers/{supplier}/edit-payments', [SupplierController::class, 'editPayments'])
        ->name('supplier.edit_payments');

    Route::post('suppliers/update-payments', [SupplierController::class, 'updatePayments'])
        ->name('suppliers.update_payments');



    Route::resource('customers', CustomerController::class);
    Route::get('customer-points', [CustomerController::class, 'getAllCustomersPoints'])
        ->name('customers.points');
    Route::post('/customer-status', [CustomerController::class, 'activeInactive'])
        ->name('customer.status');

    Route::get('store-from-sale', [CustomerController::class, 'storeFromSale'])
        ->name('customer.store_from_sale');
    Route::get('edit-store-from-sale/{id}', [CustomerController::class, 'editStoreFromSale'])
        ->name('customer.edit_store_from_sale');
    Route::post('update-store-from-sale', [CustomerController::class, 'updateStoreFromSale'])
        ->name('customer.update_store_from_sale');

    Route::get('store-from-pos', [CustomerController::class, 'storeFromPos'])
        ->name('customer.store_from_pos');

    Route::get('edit-store-from-pos/{id}', [CustomerController::class, 'editStoreFromPos'])
        ->name('customer.edit_store_from_pos');

    Route::get('get-customer-details/{id}', [CustomerController::class, 'getCustomerDetails'])
        ->name('customer.get_customer_details');

    Route::get('get-customer-view/{id}', [CustomerController::class, 'getCustomerView'])
        ->name('customer.get_customer_view');

    Route::get('customers-payment/export', CustomerPaymentExportController::class)->name('customers.payment.export');

    Route::resource('customers-payment', CustomerPaymentController::class);
    Route::get('customers-payment/history/{id}', [CustomerPaymentController::class, 'paymentHistory'])
        ->name('customers-payment.history');

    Route::get('customers-payment/due-orders/{id}', [CustomerPaymentController::class, 'getDueOrders'])
        ->name('customers-payment.due_orders');

    Route::get('customers-payment/wholesale-sales/{id}', [CustomerPaymentController::class, 'wholesalePaymentSales'])
        ->name('customers-payment.wholesale_sales');

    Route::get('customer/get_customers_by_warehouse/{id}', GetCustomersByWarehouse::class)
        ->name('people.customer.get_customers_by_warehouse');


    Route::get('customer/all-details/{id}', [CustomerController::class, 'getAllDetails'])
        ->name('customer.details');

    Route::post('customer/sales_report', [CustomerController::class, 'salesReport'])
        ->name('customer.sales_report');

    Route::get('customer/sales_report', [CustomerController::class, 'salesReport'])
        ->name('customer.sales_report');

    Route::get('customer/edit-details/{id}', [CustomerController::class, 'editDetails'])
        ->name('customer.customer_sales_edit');

    Route::patch('customer/update-details/{id}', [CustomerController::class, 'updateDetails'])
        ->name('customer.customer_update_details');

    Route::get('/customer/sales-product-report/{id}', [CustomerController::class, 'getProductReport'])
        ->name('customer.sale_products_report');

    Route::get('/customer/sales-product-report-excel/{id}', [CustomerController::class, 'getProductReportExcel'])
        ->name('customer.sale_products_report_excel');

    Route::post('customer/return_report', [CustomerController::class, 'returnReport'])
        ->name('customer.return_report');
    Route::get('customer/return_report', [CustomerController::class, 'returnReport'])
        ->name('customer.return_report');

    Route::get('customer/sales_report_pdf/{id}', [CustomerController::class, 'salesPDF'])
        ->name('customer_sales_report_pdf.salesPDF');
    Route::get('customer/sales_report_xlxs/{id}', [CustomerController::class, 'salesXLXS'])
        ->name('customer_sales_report_xlxs.salesXLXS');

    Route::get('customer/return_report_pdf/{id}', [CustomerController::class, 'returnPDF'])
        ->name('customer_return_report_pdf.returnPDF');
    Route::get('customer/return_report_xlxs/{id}', [CustomerController::class, 'returnXLXS'])
        ->name('customer_return_report_xlxs.returnXLXS');

    Route::get('customer/balance_report_pdf/{id}', [CustomerController::class, 'balancePDF'])
        ->name('customer_balance_report_pdf.balancePDF');
    Route::get('customer/balance_report_xlxs/{id}', [CustomerController::class, 'balanceXLXS'])
        ->name('customer_balance_report_xlxs.balanceXLXS');

    Route::get('customer/payment/invoice/{id}', [CustomerController::class, 'paymentInvoice'])
        ->name('customer.payment.invoice');

    Route::get('get-district', [CustomerController::class, 'getDistrict'])
        ->name('people.getDistrict');
    Route::get('get-alldistrict', [CustomerController::class, 'getallDistrict'])
        ->name('people.getallDistrict');
    Route::get('get-area', [CustomerController::class, 'getArea'])
        ->name('people.getArea');

    Route::get('/customer/search-for-people', [CustomerController::class, 'search_people_for_customer'])
        ->name('customer.search_product_for_people');

    Route::get('/supplier/search-for-people', [SupplierController::class, 'search_people_for_supplier'])
        ->name('supplier.search_people_for_supplier');


    Route::get('/resellers/search-for-people', [ResellerController::class, 'search_people_for_people'])
        ->name('reseller.search_product_for_people');

    Route::match(['get', 'post'], 'resellers/sales_report', [ResellerController::class, 'salesReport'])
        ->name('reseller.sales_report');

    Route::match(['get', 'post'], 'resellers/return_report', [ResellerController::class, 'returnReport'])
        ->name('reseller.return_report');

    Route::post('resellers/store-address', [ResellerController::class, 'storeAddress'])
        ->name('resellers.store_address');

    Route::get('resellers/{id}/show-addresses', [ResellerController::class, 'showAddresses'])
        ->name('resellers.show_addresses');

    Route::get('resellers/{id}/get-address', [ResellerController::class, 'getAddress'])
        ->name('resellers.get_address');

    Route::put('resellers/update-address', [ResellerController::class, 'updateAddress'])
        ->name('resellers.update_address');

    Route::delete('resellers/delete-address', [ResellerController::class, 'deleteAddress'])
        ->name('resellers.delete_address');

    Route::post('resellers/store-store', [ResellerController::class, 'storeStore'])
        ->name('resellers.store_store');
    Route::post('resellers/store-status', [ResellerController::class, 'changeStoreStatus'])
        ->name('resellers.store_status');
    Route::post('resellers/bulk-reactivate', [ResellerController::class, 'bulkReactivate'])
        ->name('resellers.bulk_reactivate');
    Route::post('resellers/auto-deactivate-inactive', [ResellerController::class, 'runAutoDeactivateNow'])
        ->name('resellers.auto_deactivate_now');
    Route::post('resellers/notice-templates', [ResellerController::class, 'updateNoticeTemplates'])
        ->name('resellers.notice_templates.update');
    Route::get('resellers/notices-tracking', [ResellerController::class, 'noticeTracking'])
        ->name('resellers.notices_tracking');

    Route::resource('resellers', ResellerController::class);
    Route::get('reseller-points', [ResellerController::class, 'getAllCustomersPoints'])
        ->name('resellers.points');
    Route::post('/reseller-status', [ResellerController::class, 'activeInactive'])
        ->name('reseller.status');




    Route::get('resellers-payment/due-orders/{id}', [ResellerPaymentController::class, 'getDueOrders'])
        ->name('resellers-payment.due_orders');
    Route::get('resellers-payment/resellers', [ResellerPaymentController::class, 'getResellers'])
        ->name('resellers-payment.resellers');
    Route::get('resellers-payment/{id}/history', [ResellerPaymentController::class, 'getPaymentHistory'])
        ->name('resellers-payment.history');
    Route::resource('resellers-payment', ResellerPaymentController::class);
    Route::get('resellers/all-details/{id}', [ResellerController::class, 'getAllDetails'])
        ->name('reseller.details');

    Route::get('resellers/{id}/tab/balance', [ResellerController::class, 'getBalanceTab'])
        ->name('reseller.tab.balance');
    Route::get('resellers/{id}/tab/sales', [ResellerController::class, 'getSalesTab'])
        ->name('reseller.tab.sales');
    Route::get('resellers/{id}/tab/return', [ResellerController::class, 'getReturnTab'])
        ->name('reseller.tab.return');
    Route::get('resellers/{id}/tab/payments', [ResellerController::class, 'getPaymentsTab'])
        ->name('reseller.tab.payments');
    Route::get('resellers/{id}/tab/report', [ResellerController::class, 'getReportTab'])
        ->name('reseller.tab.report');

    Route::get('resellers/statement_report_pdf/{id}', [ResellerController::class, 'statementPDF'])
        ->name('reseller_statement_report_pdf.statementPDF');
    Route::get('resellers/statement_report_xlxs/{id}', [ResellerController::class, 'statementXLXS'])
        ->name('reseller_statement_report_xlxs.statementXLXS');

    Route::get('resellers/sales_report_pdf/{id}', [ResellerController::class, 'salesPDF'])
        ->name('resellers_sales_report_pdf.salesPDF');
    Route::get('resellers/sales_report_xlxs/{id}', [ResellerController::class, 'salesXLXS'])
        ->name('reseller_sales_report_xlxs.salesXLXS');

    Route::get('reseller-pdf/{id}', [ResellerController::class, 'resellerPDF'])->name('resellers_report_pdf.resellerPDF');


    Route::get('resellers/report_xlxs/{id}', [ResellerController::class, 'resellerXLXS'])
        ->name('reseller_report_xlxs.resellerXLXS');

    Route::get('resellers/return_report_pdf/{id}', [ResellerController::class, 'returnPDF'])
        ->name('reseller_return_report_pdf.returnPDF');
    Route::get('resellers/return_report_xlxs/{id}', [ResellerController::class, 'returnXLXS'])
        ->name('reseller_return_report_xlxs.returnXLXS');

    Route::get('resellers/balance_report_pdf/{id}', [ResellerController::class, 'balancePDF'])
        ->name('reseller_balance_report_pdf.balancePDF');
    Route::get('resellers/balance_report_xlxs/{id}', [ResellerController::class, 'balanceXLXS'])
        ->name('reseller_balance_report_xlxs.balanceXLXS');

    Route::get('reseller/payment/invoice/{id}', [ResellerController::class, 'paymentInvoice'])
        ->name('reseller.payment.invoice');
    Route::get('reseller-payment/wholesale-sales/{id}', [ResellerController::class, 'resellerPaymentSales'])
        ->name('reseller-payment.wholesale_sales');

    Route::get('/resellers/paymentout-list/{id}', [ResellerController::class, 'reseller_paymentout_list'])
        ->name('reseller.paymentout_list');

    Route::get('/resellers/paymentout-details/{id}', [ResellerController::class, 'reseller_paymentout_details'])
        ->name('reseller.paymentout_details');

    Route::get('/resellers/paymentout-create/{id}', [ResellerController::class, 'reseller_paymentout_create'])
        ->name('reseller.paymentout_create');
    Route::get('/resellers/invoice-paymentout-create/{id}', [ResellerController::class, 'reseller_invoice_paymentout_create'])
        ->name('reseller.invoice_paymentout_create');

    Route::post('/resellers/paymentout-store/{id}', [ResellerController::class, 'reseller_paymentout_store'])
        ->name('reseller.paymentout_store');


    //reseller invoice
    Route::get('/resellers/list-invoice/{id}', [ResellerController::class, 'reseller_invoice_list'])
        ->name('reseller.invoice_list');

    Route::get('/resellers/sales-show-date-wise/{id}', [ResellerController::class, 'sales_show_date_wise'])
        ->name('reseller.sales_show_date_wise');

    Route::get('/resellers/invoice-show-date-wise/{id}', [ResellerController::class, 'invoice_show_date_wise'])
        ->name('reseller.invoice_show_date_wise');

    Route::get('/resellers/create-invoice/{id}', [ResellerController::class, 'reseller_create_invoice'])
        ->name('reseller.create_invoice');
		
    Route::post('/resellers/preview-invoice', [ResellerController::class, 'reseller_invoice_preview'])
        ->name('reseller.invoice_preview');

    Route::get('/resellers/edit-invoice/{id}', [ResellerController::class, 'reseller_edit_invoice'])
        ->name('reseller.edit_invoice');

    Route::post('/resellers/update-invoice/{id}', [ResellerController::class, 'reseller_update_invoice'])
        ->name('reseller.update_invoice');

    Route::post('/resellers/store-invoice/{id}', [ResellerController::class, 'reseller_store_invoice'])
        ->name('reseller.store_invoice');

    Route::get('/resellers/invoice-details/{id}', [ResellerController::class, 'reseller_invoice_details'])
        ->name('reseller.invoice_details');

    Route::get('/resellers/invoice-show/{id}', [ResellerController::class, 'reseller_invoice_show'])
        ->name('reseller.invoice_show');

    Route::get('/resellers/invoice-print/{id}', [ResellerController::class, 'reseller_invoice_print'])
        ->name('reseller.invoice_print');

    Route::get('/resellers/invoice-excel/{id}', [ResellerController::class, 'reseller_invoice_excel'])
        ->name('reseller.invoice-excel');
    Route::get('/resellers/invoice-pdf/{id}', [ResellerController::class, 'reseller_invoice_pdf'])
        ->name('reseller.invoice-pdf');

    Route::get('/search-customer', SearchCustomers::class)->name('search-customer');
});
