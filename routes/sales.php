<?php

use App\Http\Controllers\SaleController;
use App\Http\Controllers\RedxController;
use App\Http\Controllers\RecordLockController;
use App\Http\Controllers\Redx\RedxSettlementController;
use App\Http\Controllers\Sales\AddSaleCacheRemove;
use App\Http\Controllers\Sales\CancelOrderController;
use App\Http\Controllers\Sales\Refund\CustomerRefundDeleteController;
use App\Http\Controllers\Sales\Refund\CustomerRefundListController;
use App\Http\Controllers\Sales\Refund\CustomerRefundOrderDetailsController;
use App\Http\Controllers\Sales\Refund\CustomerRefundShowController;
use App\Http\Controllers\Sales\Refund\CustomerRefundStoreController;
use App\Http\Controllers\Sales\Refund\CustomerRefundVoucherPdfController;
use App\Http\Controllers\Sales\ExtraDeliveryCharge\ExtraDeliveryChargeDestroyController;
use App\Http\Controllers\Sales\ExtraDeliveryCharge\ExtraDeliveryChargeModalController;
use App\Http\Controllers\Sales\ExtraDeliveryCharge\ExtraDeliveryChargeStoreController;
use App\Http\Controllers\Sales\ExtraDeliveryCharge\ExtraDeliveryChargeUpdateController;
use App\Http\Controllers\Sales\InvoiceReturnController;
use App\Http\Controllers\Sales\NewSaleCreateController;
use App\Http\Controllers\Sales\NewSalesUpdateController;
use App\Http\Controllers\Sales\RemoveProductFromCart;
use App\Http\Controllers\Sales\SaleDeleteController;
use App\Http\Controllers\Sales\SaleCustomerInvoiceExcelController;
use App\Http\Controllers\Sales\SaleResellerInvoiceExcelController;
use App\Http\Controllers\Sales\SalesCreateController;
use App\Http\Controllers\Sales\SalesEditController;
use App\Http\Controllers\Sales\SalesEditEnableController;
use App\Http\Controllers\Sales\SalesEditNewController;
use App\Http\Controllers\Sales\SalesNewStoreController;
use App\Http\Controllers\Sales\SalesReturnEnableController;
use App\Http\Controllers\Sales\SalesStoreController;
use App\Http\Controllers\Sales\SalesUpdateController;
use App\Http\Controllers\Sales\StoreInvoiceReturnController;
use App\Http\Controllers\Sales\UpdatedSalesTotalCalculation;
use App\Http\Controllers\Sales\UpdateSaleCacheRemove;
use App\Http\Controllers\Sales\UpdateSalePrice;
use App\Http\Controllers\Sales\UpdateSearchProductDetails;
use App\Http\Controllers\PaperflyController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/sales', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('list', [SaleController::class, 'index'])
        ->name('sales.index');
    Route::get('view/{id}', [SaleController::class, 'show'])
        ->name('sales.view');
    Route::get('toggle-reseller-payment-permission/{id}', [SaleController::class, 'toggleResellerPaymentPermission'])
        ->name('sales.toggleResellerPaymentPermission');
    Route::get('sales-modal/{id}', [SaleController::class, 'sales_modal'])
        ->name('sales.modal');
    Route::get('send_parcel/{id}', [RedxController::class, 'create_new_parcel'])
        ->name('sales.sendParcel');
    Route::get('send_paperfly/{id}', [PaperflyController::class, 'create_new_parcel'])
        ->name('sales.sendPaperfly');
    Route::get('paperfly/api', [PaperflyController::class, 'getThanasByDistrict'])
        ->name('sales.paperfly.getThanasByDistrict');
    Route::get('paperfly/district-areas', [PaperflyController::class, 'getAreasByDistrict'])
        ->name('sales.paperfly.district-areas');
    Route::get('paperfly/search-areas', [PaperflyController::class, 'searchAreas'])
        ->name('sales.paperfly.search-areas');
    Route::post('paperfly/parcel_store', [PaperflyController::class, 'parcel_store'])
        ->name('sales.paperfly.parcel_store');
    Route::get('generate-pdf/{id}', [SaleController::class, 'generatePDF'])
        ->name('sales.generatePDF');
    Route::get('print-invoice/{id}', [SaleController::class, 'printInvoice'])
        ->name('sales.printInvoice');
    Route::get('print-store-invoice/{id}', [SaleController::class, 'printStoreInvoice'])
        ->name('sales.printStoreInvoice');
    Route::get('print-reseller-invoice/{id}', [SaleController::class, 'printResellerInvoice'])
        ->name('sales.printResellerInvoice');

    Route::get('print-customer-invoice/{id}', [SaleController::class, 'printCustomerInvoice'])
        ->name('sales.printCustomerInvoice');
    Route::get('add', [SaleController::class, 'create'])
        ->name('sales.add');
    Route::post('store', [SaleController::class, 'store'])
        ->name('sales.store-old');
    Route::get('edit/{id}', [SaleController::class, 'edit'])
        ->name('sales.edit-old');
    Route::patch('update/{id}', [SaleController::class, 'update'])
        ->name('sales.update-old');

    Route::get('sales-orderaddressmodal/{id}', [SaleController::class, 'sales_orderaddressmodal'])
        ->name('sales.orderaddressmodal');

    Route::post('orderaddressupdate/{id}', [SaleController::class, 'orderaddressupdate'])
        ->name('sales.orderaddressupdate');

    Route::get('add-sale-by-quotation/{id}', [SaleController::class, 'add_sale_by_quotation'])
        ->name('add_sale_by_quotation');
    Route::get('sale-return/{id}', [SaleController::class, 'sale_return'])
        ->name('sales.return');
    Route::get('giftcard', [SaleController::class, 'giftCard'])
        ->name('sales.giftcard');

    Route::post('sales-payment', [SaleController::class, 'sales_payment'])
        ->name('sales.payment');
    Route::get('sales-histroy/{id}', [SaleController::class, 'sales_histroy'])
        ->name('sales.histroy');
    Route::get('get-sales-histroy/{id}', [SaleController::class, 'get_sales_histroy'])
        ->name('sales.get');

    Route::get('sales-search/{id}', [SaleController::class, 'salesSearch'])
        ->name('sales.sales_search');
    Route::get('sales-search-excel', [SaleController::class, 'salesSearchExcel'])
        ->name('sales.sales_search_excel');
    Route::get('sales-search-pdf', [SaleController::class, 'salesSerachPdf'])
        ->name('sales.sales-search_pdf');

    Route::post('sales-details', [SaleController::class, 'saleDetails'])
        ->name('sales.sales_details');

    Route::get('/sales-get-total-amount-quantity', [SaleController::class, 'sales_get_total_amount_quantity'])
        ->name('sales_get_total_amount_quantity');
    Route::get('/update-sales-get-total-amount-quantity', [SaleController::class, 'update_sales_get_total_amount_quantity'])
        ->name('update_sales_get_total_amount_quantity');

    Route::get('/sales-cart-product-delete', [SaleController::class, 'sales_cart_product_delete'])
        ->name('sales_cart_product_delete');
    Route::get('/update-sales-cart-product-delete', [SaleController::class, 'update_sales_cart_product_delete'])
        ->name('update_sales_cart_product_delete');
    Route::get('/update-search-product-details', [SaleController::class, 'update_search_product_details'])
        ->name('update_search_product_details');

    Route::get('sales-excel', [SaleController::class, 'salesDetailsExcel'])
        ->name('sales.sales_excel');
    Route::get('sales-pdf', [SaleController::class, 'salesDetailsPdf'])
        ->name('sales.sales_pdf');
    Route::get('/filtered-sales', [SaleController::class, 'byFilter'])
        ->name('sale.filter');
    Route::put('customer-update/{id}', [SaleController::class, 'customerUpdate'])
        ->name('customer.update');
    Route::get('get-district', [SaleController::class, 'getCustomerArea'])
        ->name('customer.getArea');
    Route::get('customer-view', [SaleController::class, 'customerShow'])
        ->name('customer.view');
    Route::get('/session-destroy', [SaleController::class, 'sale_session_destroy'])
        ->name('sale_session_destroy');
    Route::get('/update-session-destroy', [SaleController::class, 'update_sale_session_destroy'])
        ->name('update_sale_session_destroy');

    Route::get('/change-order-status', [SaleController::class, 'change_order_status'])
        ->name('change.order_status');

    Route::get('/warehouse/{id}', [SaleController::class, 'getDataByWarehouse'])
        ->name('sale.by_warehouse');

    Route::get('/resellersales/{id}', [SaleController::class, 'getDataByReseller'])
        ->name('sale.by_reseller');

    Route::get('new-create', SalesCreateController::class)->name('sales.new-create');

    Route::post('/', SalesStoreController::class)->name('sales.store');

    Route::post('qutation-store', [SaleController::class, 'qutationStore'])
        ->name('sales.qutationStore');

    Route::get('/cancel-order', CancelOrderController::class)->name('sales.cancel-order');
    Route::get('/return/invoice', InvoiceReturnController::class)->name('sales.return.invoice');
    Route::post('/return/invoice', StoreInvoiceReturnController::class)->name('sales.return.invoice.store');

    // Customer Refund Routes (Invokable)
    Route::get('customer-refunds', CustomerRefundListController::class)
        ->name('sales.customer_refunds.index');
    Route::post('customer-refunds', CustomerRefundStoreController::class)
        ->name('sales.customer_refunds.store');
    Route::get('customer-refunds/{id}/details', CustomerRefundOrderDetailsController::class)
        ->name('sales.customer_refunds.order_details');
    Route::get('customer-refunds/{id}/voucher-pdf', CustomerRefundVoucherPdfController::class)
        ->name('sales.customer_refunds.voucher_pdf');
    Route::get('customer-refunds/{id}', CustomerRefundShowController::class)
        ->name('sales.customer_refunds.show');
    Route::delete('customer-refunds/{id}', CustomerRefundDeleteController::class)
        ->name('sales.customer_refunds.destroy');

    //Extra delivery charge
    Route::get('extra-delivery-charge/{id?}', ExtraDeliveryChargeModalController::class)
        ->name('sales.extra-delivery-charge');
    Route::post('extra-delivery-charge', ExtraDeliveryChargeStoreController::class)
        ->name('sales.extra-delivery-charge.store');
    Route::put('extra-delivery-charge/{id}', ExtraDeliveryChargeUpdateController::class)
        ->name('sales.extra-delivery-charge.update');
    Route::delete('extra-delivery-charge/{id}', ExtraDeliveryChargeDestroyController::class)
        ->name('sales.extra-delivery-charge.destroy');
    Route::delete('/{sales}', SaleDeleteController::class)
        ->name('sales.destroy');

    Route::get('/update-cash-destroy/{id}', UpdateSaleCacheRemove::class)
        ->name('update-sale-cash-remove');

    Route::get('/add-cash-destroy/{id}', AddSaleCacheRemove::class)
        ->name('add-sale-cash-remove');

    Route::get('/update-search-product-details-new', UpdateSearchProductDetails::class)
        ->name('update-search-product-details-new');

    Route::get('/update-sale-price', UpdateSalePrice::class)
        ->name('update-sale-price');
    Route::get('create', NewSaleCreateController::class)->name('sales.create');
    Route::post('/', SalesNewStoreController::class)->name('sales.new-store');
    Route::put('/{sales}', SalesUpdateController::class)->name('sales.update');
    Route::put('/{sales}/new', NewSalesUpdateController::class)->name('sales.update.new');
    Route::get('/{sales}/edit-old', SalesEditController::class)->name('sales.edit-old');
    Route::get('/{sales}/edit', SalesEditNewController::class)->name('sales.edit');
    Route::get('/update-sales-total-amount-quantity', UpdatedSalesTotalCalculation::class)
        ->name('update-sales-total-amount-quantity');
    Route::get('/remove-product-from-cart', RemoveProductFromCart::class)
        ->name('remove-product-from-cart');
    Route::put('/{sale}/return-enable', SalesReturnEnableController::class)
        ->name('sales.return.enable');

    Route::put('/{sale}/edit-enable', SalesEditEnableController::class)
        ->name('sales.edit.enable');

    Route::get('{sale}/customer-invoice-excel', SaleCustomerInvoiceExcelController::class)
        ->name('sales.customer.invoice.excel');

    Route::get('{sale}/reseller-invoice-excel', SaleResellerInvoiceExcelController::class)
        ->name('sales.reseller.invoice.excel');

    Route::post('record-lock/heartbeat', [RecordLockController::class, 'heartbeat'])
        ->name('record-lock.heartbeat');
    Route::post('record-lock/release', [RecordLockController::class, 'release'])
        ->name('record-lock.release');

    Route::get('redx-settlement/create', [RedxSettlementController::class, 'create'])
        ->name('sales.redx-settlement.create');
    Route::post('redx-settlement/store', [RedxSettlementController::class, 'store'])
        ->name('sales.redx-settlement.store');
    Route::get('redx-settlement', [RedxSettlementController::class, 'index'])
        ->name('sales.redx-settlement.index');
    Route::get('redx-settlement/{id}', [RedxSettlementController::class, 'show'])
        ->name('sales.redx-settlement.show');
});
