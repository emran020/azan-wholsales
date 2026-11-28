<?php

use App\Http\Controllers\Adjustment\AdjustmentCacheRemove;
use App\Http\Controllers\Adjustment\AdjustmentCreateController;
use App\Http\Controllers\Adjustment\AdjustmentStoreController;
use App\Http\Controllers\GroupProductController;
use App\Http\Controllers\ComboProductController;
use App\Http\Controllers\MedicineProductController;
use App\Http\Controllers\Product\EditPrintProductLabel;
use App\Http\Controllers\Product\PrintEditPrintProductLabel;
use App\Http\Controllers\Product\PrintProductLabel;
use App\Http\Controllers\Product\ProductAllMedicineDetailsController;
use App\Http\Controllers\Product\PublishProduct;
use App\Http\Controllers\Product\UnpublishProduct;
use App\Http\Controllers\Product\ProductAllDetailsController;
use App\Http\Controllers\Product\SaleProductSearchController;
use App\Http\Controllers\Product\SkuStockExportController;
use App\Http\Controllers\Product\SkuStockImportController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSearchController;
use App\Http\Controllers\ProductStockNotifyController;
use App\Http\Controllers\StockCountController;
use App\Http\Controllers\QuantityAdjustmentController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::resource('products', ProductController::class);

    Route::get('/product/create/csv', [ProductController::class, 'importView'])
    ->name('product.create_csv');
    Route::post('/product/save/csv', [ProductController::class, 'importProduct'])
    ->name('product.store_csv');

	Route::post('/product/saleupdate/{id}', [SaleController::class, 'updateorder'])
    ->name('product.updateorder');

    Route::get('/product/download/csv', [ProductController::class, 'downloadCsv'])
    ->name('product.download_csv');

    Route::get('/product/sku-stock-import', SkuStockImportController::class)
        ->name('product.sku_stock_import');
    Route::post('/product/sku-stock-export', SkuStockExportController::class)
        ->name('product.sku_stock_export');

    Route::resource('group-products', GroupProductController::class);
    Route::get('group-products-modal/{id}', [GroupProductController::class, 'group_products_modal'])
        ->name('group.modal');
    Route::post('/product/receive', [ProductController::class, 'receiveData'])
        ->name('product.receive');
    Route::post('/group-product/receive', [GroupProductController::class, 'receiveData'])
        ->name('group-product.receive');
    Route::get('/product/getsubcate', [ProductController::class, 'getSubCategories'])
        ->name('product.getsubcate');
    Route::get('/product/import_csv', [ProductController::class, 'import_csv'])
        ->name('product.import_csv');
    Route::get('/product/print_barcodes', [ProductController::class, 'print_barcodes'])
        ->name('product.print_barcodes');
    Route::get('/filtered-products', [ProductController::class, 'byFilter'])
        ->name('product.filter');
    Route::get('/get-single-products', [GroupProductController::class, 'getSingleProducts'])
        ->name('single.products');
    Route::post('/remove-product-image', [ProductController::class, 'remove_product_image'])
        ->name('remove.product.image');

	Route::resource('combo-products', ComboProductController::class);
	Route::get('combo-products-modal', [ComboProductController::class, 'combo_products_modal'])
        ->name('combo.modal');
	Route::post('/combo-product/receive', [ComboProductController::class, 'receiveData'])
        ->name('combo-product.receive');

    Route::resource('medicine-products', MedicineProductController::class);
    Route::post('/medicine-product/receive', [MedicineProductController::class, 'receiveData'])
        ->name('medicine-product.receive');
	Route::get('/product/searchfromcomboproduct', [ProductController::class, 'search_combo_product'])
        ->name('product.search_combo_product');
	Route::get('/product/search-combo-product-details', [ComboProductController::class, 'search_product_details'])
        ->name('product.search_combo_product_details');
	Route::get('/product/product-excel-by-combo', [ComboProductController::class, 'comboExcel'])
        ->name('product.product_excel_by_combo');


    /*Route::get('/product/all-details/{id}', [ProductController::class, 'all_details'])
        ->name('product.all_details');*/
    Route::get('/product-details-pdf/{id}', [ProductController::class, 'product_details_pdf'])
        ->name('product.details_pdf');

    Route::get('/product/{id}/sales-pdf', [ProductAllDetailsController::class, 'salesPdf'])
        ->name('product.sales_pdf');
    Route::get('/product/{id}/sales-excel', [ProductAllDetailsController::class, 'salesExcel'])
        ->name('product.sales_excel');
    Route::get('/product-sales-pdf', [ProductAllDetailsController::class, 'salesPdf']);
    Route::get('/product-sales-excel', [ProductAllDetailsController::class, 'salesExcel']);

    Route::get('/product/{id}/combo-sales-pdf', [ProductAllDetailsController::class, 'comboSalesPdf'])
        ->name('product.combo_sales_pdf');
    Route::get('/product/{id}/combo-sales-excel', [ProductAllDetailsController::class, 'comboSalesExcel'])
        ->name('product.combo_sales_excel');

    Route::get('/product/{id}/return-pdf', [ProductAllDetailsController::class, 'returnPdf'])
        ->name('product.return_pdf');
    Route::get('/product/{id}/return-excel', [ProductAllDetailsController::class, 'returnExcel'])
        ->name('product.return_excel');
    Route::get('/product-return-pdf', [ProductAllDetailsController::class, 'returnPdf']);
    Route::get('/product-return-excel', [ProductAllDetailsController::class, 'returnExcel']);

    Route::get('/product/{id}/purchase-pdf', [ProductAllDetailsController::class, 'purchasePdf'])
        ->name('product.purchase_pdf');
    Route::get('/product/{id}/purchase-excel', [ProductAllDetailsController::class, 'purchaseExcel'])
        ->name('product.purchase_excel');
    Route::get('/product-purchase-pdf', [ProductAllDetailsController::class, 'purchasePdf']);
    Route::get('/product-purchase-excel', [ProductAllDetailsController::class, 'purchaseExcel']);

    Route::get('/product/{id}/purchase-return-pdf', [ProductAllDetailsController::class, 'purchaseReturnPdf'])
        ->name('product.purchase_return_pdf');
    Route::get('/product/{id}/purchase-return-excel', [ProductAllDetailsController::class, 'purchaseReturnExcel'])
        ->name('product.purchase_return_excel');
    Route::get('/product-purchase-return-pdf', [ProductAllDetailsController::class, 'purchaseReturnPdf']);
    Route::get('/product-purchase-return-excel', [ProductAllDetailsController::class, 'purchaseReturnExcel']);

    Route::get('/product/{id}/transfer-pdf', [ProductAllDetailsController::class, 'transferPdf'])
        ->name('product.tranfer_pdf');
    Route::get('/product/{id}/transfer-excel', [ProductAllDetailsController::class, 'transferExcel'])
        ->name('product.tranfer_excel');
    Route::get('/product-transfer-pdf', [ProductAllDetailsController::class, 'transferPdf']);
    Route::get('/product-transfer-excel', [ProductAllDetailsController::class, 'transferExcel']);

    Route::get('/product/{id}/quotation-pdf', [ProductAllDetailsController::class, 'quotationPdf'])
        ->name('product.quatation_pdf');
    Route::get('/product/{id}/quotation-excel', [ProductAllDetailsController::class, 'quotationExcel'])
        ->name('product.quatation_excel');
    Route::get('/product-quatation-pdf', [ProductAllDetailsController::class, 'quotationPdf']);
    Route::get('/product-quatation-excel', [ProductAllDetailsController::class, 'quotationExcel']);

    Route::get('/product/{id}/quantity-adjustment-pdf', [ProductAllDetailsController::class, 'quantityAdjustmentPdf'])
        ->name('product.quantity_adjustment_pdf');
    Route::get('/product/{id}/quantity-adjustment-excel', [ProductAllDetailsController::class, 'quantityAdjustmentExcel'])
        ->name('product.quantity_adjustment_excel');
    Route::get('/product-quantity-adjustment-pdf', [ProductAllDetailsController::class, 'quantityAdjustmentPdf']);
    Route::get('/product-quantity-adjustment-excel', [ProductAllDetailsController::class, 'quantityAdjustmentExcel']);

    Route::post('/product/publish/{id}', PublishProduct::class)
        ->name('product.publish');
    Route::post('/product/unpublish/{id}', UnpublishProduct::class)
        ->name('product.unpublish');
    Route::get('/product/publish-for-eurasia/{id}', [ProductController::class, 'productPublishForEurasia'])
        ->name('product.publish.eurasia');
    Route::get('/product/unpublish-for-eurasia/{id}', [ProductController::class, 'productUnPublishForEurasia'])
        ->name('product.unpublish.eurasia');


	Route::get('/product/publishcombo/{id}', [ComboProductController::class, 'productPublish'])
        ->name('product.publishcombo');
    Route::get('/product/unpublishcombo/{id}', [ComboProductController::class, 'productUnPublish'])
        ->name('product.unpublishcombo');
    Route::get('/product/publishcombo-for-eurasia/{id}', [ComboProductController::class, 'productPublishForEurasia'])
        ->name('product.publishcombo.eurasia');
    Route::get('/product/unpublishcombo-for-eurasia/{id}', [ComboProductController::class, 'productUnPublishForEurasia'])
        ->name('product.unpublishcombo.eurasia');


    Route::group(['prefix' => 'product'], function () {
        Route::resource('quantity_adjustments', QuantityAdjustmentController::class);
        Route::get('/adjustment-details', [QuantityAdjustmentController::class, 'adjustment_details'])
            ->name('adjustment_details');
        Route::get('/adjustment-details-session-forget', [QuantityAdjustmentController::class, 'adjustment_details_session_forget'])
            ->name('adjustment_details_session_forget');
        Route::get('/count-adjustment-quantity', [QuantityAdjustmentController::class, 'count_adjustment_quantity'])
            ->name('count_adjustment_quantity');
        Route::get('/quantity-adjustment-product-delete', [QuantityAdjustmentController::class, 'quantity_adjustment_product_delete'])
            ->name('quantity_adjustment_product_delete');
        Route::get('/create_adjustment_otp', [QuantityAdjustmentController::class, 'create_adjustment_otp'])
            ->name('create_adjustment_otp');
        Route::get('/adjustment_otp', [QuantityAdjustmentController::class, 'adjustment_otp'])
            ->name('adjustment_otp');
        Route::get('/check_adjustment_otp', [QuantityAdjustmentController::class, 'check_adjustment_otp'])
            ->name('check_adjustment_otp');

        Route::get('/product/update-adjustment-details', [QuantityAdjustmentController::class, 'update_adjustment_details'])
            ->name('update_adjustment_details');
        Route::get('/update-quantity-adjustment-product-delete', [QuantityAdjustmentController::class, 'update_quantity_adjustment_product_delete'])
            ->name('update_quantity_adjustment_product_delete');
        Route::get('/update-adjustment-details-session-forget', [QuantityAdjustmentController::class, 'update_adjustment_details_session_forget'])
            ->name('update_adjustment_details_session_forget');

        Route::get('/quantity-adjustments/create', AdjustmentCreateController::class)->name('quantity-adjustments.create');
        Route::post('/quantity-adjustments', AdjustmentStoreController::class)->name('quantity-adjustments.store');
        Route::get('/quantity-adjustments/cache-remove', AdjustmentCacheRemove::class)->name('quantity-adjustments.cache-remove');
    });

    Route::get('/product/stock_counts', [StockCountController::class, 'index'])
        ->name('product.stock_counts');
    Route::get('/product/count_stock', [StockCountController::class, 'create'])
        ->name('product.count_stock');
    Route::get('/product/stock-notify', [ProductStockNotifyController::class, 'index'])
        ->name('product.stock_notify');

    Route::get('/product/search', [ProductController::class, 'search_product'])
        ->name('product.search_product');
	Route::get('/product/search_product_list', [ProductController::class, 'search_product_list'])
        ->name('product.search_product_list');
	Route::get('/product/searchfromgroupproduct', [ProductController::class, 'search_group_product'])
        ->name('product.search_group_product');
    Route::get('/product/search-for-purchase', [ProductController::class, 'search_product_for_purchase'])
        ->name('product.search_product_for_purchase');

    Route::get('/product/search-product-details', [ProductController::class, 'search_product_details'])
        ->name('product.search_product_details');
    Route::get('/product/warehouse/{id}', [ProductController::class, 'getDataByWarehouse'])
        ->name('product.by_warehouse');

    // product search history list route
    Route::get('/search-history', [ProductSearchController::class, 'searchHistory'])
        ->name('search.history');
    Route::get('/search-history-pdf', [ProductSearchController::class, 'searchHistoryPdf'])
        ->name('search_history.pdf');
    Route::get('/search-history-excel', [ProductSearchController::class, 'searchHistoryExcel'])
        ->name('search_history.excel');
    // ---testing routes--- for product search api.
    Route::get('/search-products', [ProductSearchController::class, 'searchProducts'])
        ->name('search.products');
    Route::get('/result-search-products', [ProductSearchController::class, 'getDataBySearch'])
        ->name('result.search.products');

    Route::get('/product/all-details/{id}', ProductAllDetailsController::class)
        ->name('product.all_details');
    Route::get('/product/{id}/tab/{tab}', [ProductAllDetailsController::class, 'loadTab'])
        ->name('product.tab.load');
    Route::get('/product/{id}/stock-history-pdf', [ProductAllDetailsController::class, 'stockHistoryPdf'])
        ->name('product.stock_history_pdf');
    Route::get('/product/{id}/stock-history-excel', [ProductAllDetailsController::class, 'stockHistoryExcel'])
        ->name('product.stock_history_excel');
    Route::get('/product/all-medecine-details/{id}', ProductAllMedicineDetailsController::class)
        ->name('product.all-medecine-details');
    Route::get('/product/print-product-label/{id}', PrintProductLabel::class)
        ->name('product.print-product-label');
    Route::get('/product/edit-product-label/{id}', EditPrintProductLabel::class)
        ->name('product.edit-product-label');
    Route::put('/product/edit-product-label/{id}', PrintEditPrintProductLabel::class)
        ->name('product.edit-product-label');
    Route::get('/product/edit-search', SaleProductSearchController::class)
        ->name('product.edit-search');

    Route::get('/product/new-search-product', [ProductController::class, 'newSearchProduct'])
        ->name('product.new-search-product');
    Route::get('/product/discount-products', [ProductController::class, 'getProductsByDiscountPercentage'])
        ->name('product.discount-products');
});
