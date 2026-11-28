<?php

use App\Http\Controllers\AdjustmentReportController;
use App\Http\Controllers\Report\BalanceReportController;
use App\Http\Controllers\Report\BrandReportController;
use App\Http\Controllers\Report\CategoryReportController;
use App\Http\Controllers\Report\CustomerReportController;
use App\Http\Controllers\Report\SalesReportController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Report\Inventory\InventoryReportIndexController;
use App\Http\Controllers\Report\InventoryController;
use App\Http\Controllers\Report\ProductReportController;
use App\Http\Controllers\Report\PurchaseReportController;
use App\Http\Controllers\Report\StaffReportController;
use App\Http\Controllers\Report\SupplierReportController;
use App\Http\Controllers\Report\TransfersReportController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/report', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::get('/income', [BalanceReportController::class, 'incomeReport'])->name('report.income');
    Route::get('/get_income', [BalanceReportController::class, 'getIncomeReport'])->name('report.get_income');
    Route::get('/income_excel', [BalanceReportController::class, 'excel_income'])->name('report.income.excel');
    Route::get('/income_pdf', [BalanceReportController::class, 'pdf_income'])->name('report.income.pdf');

    Route::get('/expense', [BalanceReportController::class, 'expenseReport'])->name('report.expense');
    Route::get('/get_expense', [BalanceReportController::class, 'getExpenseReport'])->name('report.get_expense');
    Route::get('/expense_excel', [BalanceReportController::class, 'excel_expense'])->name('report.expense.excel');
    Route::get('/expense_pdf', [BalanceReportController::class, 'pdf_expense'])->name('report.expense.pdf');
	//balance Report
	Route::get('/balance', [BalanceReportController::class, 'balanceReport'])->name('report.balance');
    Route::get('/get_balance', [BalanceReportController::class, 'getBalanceReport'])->name('report.get_balance');
    Route::get('/balance/excel', [BalanceReportController::class, 'balanceExcel'])->name('report.balanceExcel');
    Route::get('/balance/pdf', [BalanceReportController::class, 'balancePdf'])->name('report.balancePdf');

    // Inventory Report
    Route::get('/inventory', InventoryReportIndexController::class)->name('inventory.index');
    Route::resource('inventory', InventoryController::class)->except(['index']);
    Route::post('/inventory_details', [InventoryController::class, 'inventory_details'])->name('report.inventory.details');

    Route::get('/export/{warehouse}', [InventoryController::class, 'export'])->name('report.inventory.export');
    Route::get('/pdf/{warehouse}', [InventoryController::class, 'pdf'])->name('report.inventory.pdf');

    Route::get('/all_inventory_excel', [InventoryController::class, 'allInventoryExcel'])->name('report.inventory.all_inventory_excel');
    Route::get('/all_inventory_pdf', [InventoryController::class, 'allInventoryPdf'])->name('report.inventory.all_inventory_pdf');
    // Low Inventory Report
    Route::get('/low_inventory', [InventoryController::class, 'low_inventory'])->name('report.low.inventory');
    Route::post('/low_inventory_details', [InventoryController::class, 'low_inventory_details'])->name('report.low.details');

    Route::get('/low_inventory_excel', [InventoryController::class, 'lowInventoryExcel'])->name('report.inventory.low_inventory_excel');
    Route::get('/low_inventory_pdf', [InventoryController::class, 'lowInventoryPdf'])->name('report.inventory.low_inventory_pdf');

    Route::get('/excel/{warehouse}', [InventoryController::class, 'excel'])->name('report.low.excel');
    Route::get('/low_pdf/{warehouse}', [InventoryController::class, 'low_pdf'])->name('report.low.pdf');

    // ---Purchase--- Report Routes...
    Route::get('/purchase-report', [PurchaseReportController::class, 'getPurchaseReport'])
        ->name('report.purchase_report');
    Route::get('/purchase-report-pdf', [PurchaseReportController::class, 'purchasePdf'])
        ->name('report.purchase_report.Pdf');
    Route::get('/purchase-report-excel', [PurchaseReportController::class, 'purchaseExcel'])
        ->name('report.purchase_report.Excel');

    Route::get('/purchase-report-by-item', [PurchaseReportController::class, 'getPurchaseReportByItem'])
        ->name('report.purchase_report_by_item');
    Route::get('/purchase-item-report-pdf', [PurchaseReportController::class, 'purchaseItemPdf'])
        ->name('report.purchase_item_report.Pdf');
    Route::get('/purchase-item-report-excel', [PurchaseReportController::class, 'purchaseItemExcel'])
        ->name('report.purchase_item_report.Excel');

    Route::get('/purchase-report-by-all-product', [PurchaseReportController::class, 'getPurchaseReportByProduct'])
        ->name('report.purchase_report_by_product');
    Route::get('/all-purchase-report-excel', [PurchaseReportController::class, 'allPurchaseReportExcel'])
        ->name('report.all_purchase_report.Excel');
    Route::get('/all-purchase-report-pdf', [PurchaseReportController::class, 'allPurchaseReportPdf'])
        ->name('report.all_purchase_report.Pdf');

    Route::get('/report-by-search-product', [PurchaseReportController::class, 'getReportBySearchProduct'])
        ->name('report.report_by_search_product');
    Route::get('/purchase-report-excel-by-product', [PurchaseReportController::class, 'purchaseReportExcelByProduct'])
        ->name('report.purchase_report_by_single_product.Excel');
    Route::get('/purchase-report-pdf-by-product', [PurchaseReportController::class, 'purchaseReportPdfByProduct'])
        ->name('report.purchase_report_by_single_product.Pdf');
	//------Profit Report----------
	Route::get('/sale-profit', [SalesReportController::class, 'saleProfit'])
        ->name('report.sale_profit');
	Route::get('/sale-profit-excel', [SalesReportController::class, 'downloadSaleProfitExcel']);
    // ---Sales--- Report Routes...
    Route::get('/sales-report', [SalesReportController::class, 'saleReport'])
        ->name('report.sale_report');
    Route::get('/salesExcel', [SalesReportController::class, 'salesExcel'])
        ->name('report.salesExcel'); 
	Route::get('/salesProfitExcel', [SalesReportController::class, 'salesProfitExcel'])
        ->name('report.salesProfitExcel');
    Route::get('/salesPdf', [SalesReportController::class, 'salesPdf'])
        ->name('report.salesPdf');

    Route::get('/sale-report-by-all-product', [SalesReportController::class, 'getProductReport'])
        ->name('report.report_product');
    Route::get('/sale-report-by-product', [SalesReportController::class, 'getReportByProduct'])
        ->name('report.report_by_product');

    Route::get('/sale-report-by-all-product-pdf', [SalesReportController::class, 'getReportAllProductPdf'])
        ->name('report.report_all_product_pdf');
    Route::get('/sale-report-by-all-product-excel', [SalesReportController::class, 'getReportAllProductExcel'])
        ->name('report.report_all_product_excel');

    Route::get('/sale-report-by-product-pdf', [SalesReportController::class, 'getReportByProductPdf'])
        ->name('report.report_by_product_pdf');
    Route::get('/sale-report-by-product-excel', [SalesReportController::class, 'getReportByProductExcel'])
        ->name('report.report_by_product_excel');

    Route::get('/sale-item-report', [SalesReportController::class, 'getItem'])
        ->name('report.item_report');
    Route::get('/sale-item-excel', [SalesReportController::class, 'itemExcel'])
        ->name('report.item_excel');
    Route::get('/sale-item-pdf', [SalesReportController::class, 'itemPdf'])
        ->name('report.item_pdf');

    //---Product--- Report Routes...
    Route::get('/product-report', [ProductReportController::class, 'getProductReport'])
        ->name('report.product_report');

	Route::get('/product-sales-return-report', [ProductReportController::class, 'getProductSalesReturnReport'])
        ->name('report.product_sales_return_report');

    Route::post('/product-report-filter', [ProductReportController::class, 'getProductReportFilter'])
        ->name('report.product_report_filter');

    Route::get('/product-report-excel', [ProductReportController::class, 'getProductReportExcel'])
        ->name('report.product_report_excel');
    Route::get('/product-report-pdf', [ProductReportController::class, 'getProductReportPdf'])
        ->name('report.product_report_pdf');

    Route::get('/product-quantity-alerts', [ProductReportController::class, 'getProductQuantityAlerts'])
        ->name('report.product_quantity_alerts');
    Route::get('/product-quantity-alerts/warehouse/{id}', [ProductReportController::class, 'getProductQuantityAlertsByWarehouse'])
        ->name('report.product_quantity_alerts_by_warehouse');
    Route::get('/product-quantity-alerts-pdf', [ProductReportController::class, 'getProductQuantityAlertsPdf'])
        ->name('report.product_quantity_alerts_pdf');
    Route::get('/product-quantity-alerts-excel', [ProductReportController::class, 'getProductQuantityAlertsExcel'])
        ->name('report.product_quantity_alerts_excel');

    // Adjustments Report
        Route::get('/adjustment-report', [AdjustmentReportController::class, 'getAdjustmentReport'])
        ->name('report.adjustment_report');
        Route::get('/adjustment-report-excel', [AdjustmentReportController::class, 'getAdjustmentReportExcel'])
        ->name('report.adjustment_report_excel');
        Route::get('/adjustment-report_pdf', [AdjustmentReportController::class, 'getAdjustmentReportPdf'])
        ->name('report.adjustment_report_pdf');

	//transfers Reports
    Route::get('/transfers-report', [TransfersReportController::class, 'getTransfersReport'])
    ->name('report.transfers_report');
    Route::get('/transfers-report_pdf', [TransfersReportController::class, 'getTransfersReportPdf'])
        ->name('report.transfers_report_pdf');
    Route::get('/transfers-report_excel', [TransfersReportController::class, 'getTransfersReportExcel'])
        ->name('report.transfers_report_excel');

    //---Category--- Report Routes...
    Route::get('/category-report', [CategoryReportController::class, 'getCategoryReport'])
        ->name('report.category_report');

    Route::get('/category-report-excel', [CategoryReportController::class, 'categoryExcel'])
        ->name('report.category_report_excel');
    Route::get('/category-report-pdf', [CategoryReportController::class, 'categoryPdf'])
        ->name('report.category_report_pdf');

    //---Brand--- Report Routes...
    Route::get('/brand-report', [BrandReportController::class, 'getBrandReport'])
        ->name('report.brand_report');

    Route::get('/brand-product-report', [BrandReportController::class, 'getBrandProductReport'])
        ->name('report.brand_product_report');
    Route::get('/brand-product-report-csv', [BrandReportController::class, 'brandProductCsv'])
        ->name('report.brand_product_report_csv');
    Route::get('/brand-product-report-pdf', [BrandReportController::class, 'brandProductPdf'])
        ->name('report.brand_product_report_pdf');

    Route::get('/brand-report-excel', [BrandReportController::class, 'brandExcel'])
        ->name('report.brand_report_excel');
    Route::get('/brand-report-pdf', [BrandReportController::class, 'brandPdf'])
        ->name('report.brand_report_pdf');

    //---Customer--- Report Routes...
    Route::get('/customer-report', [CustomerReportController::class, 'getCustomerReport'])
        ->name('report.customer_report');

    Route::get('/all-customer-report-excel', [CustomerReportController::class, 'allCustomerReportExcel'])
        ->name('report.all_customer_report_excel');
    Route::get('/all-customer-report-pdf', [CustomerReportController::class, 'allCustomerReportPdf'])
        ->name('report.all_customer_report_pdf');

    //---Supplier--- Report Routes...
    Route::get('/supplier-report', [SupplierReportController::class, 'getSupplierReport'])
        ->name('report.supplier_report');

    Route::get('/all-supplier-report-excel', [SupplierReportController::class, 'allSupplierReportExcel'])
        ->name('report.all_supplier_report_excel');
    Route::get('/all-supplier-report-pdf', [SupplierReportController::class, 'allSupplierReportPdf'])
        ->name('report.all_supplier_report_pdf');

    //---Staff--- Report Routes...
    Route::get('/staff-report', [StaffReportController::class, 'getStaffReport'])
        ->name('report.staff_report');
});
