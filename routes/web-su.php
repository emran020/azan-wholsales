<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckDataController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\CustomerGroupController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistrictController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\EuTubeController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\LogoController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductUnitController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SiteSettingDetailsController;
use App\Http\Controllers\SliderController;
use App\Http\Controllers\SocialEventController;
use App\Http\Controllers\PromoadsController;
use App\Http\Controllers\SystemSettingController;
use App\Http\Controllers\TaxRateController;
use App\Http\Controllers\ProductColorController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductSizeController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\FacebookController;
use App\Http\Controllers\PacketSizeController;
use App\Http\Controllers\RedxController;
use App\Http\Controllers\OfferController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

Route::get('/', function () {
    // return view('welcome');
    return redirect()->route('login');
});

// update empty product slug
Route::get('/product_slug', function () {
    $pws = Product::where('slug', null)->orWhere('slug', '')->get();
    foreach ($pws as  $item) {
        Product::where('id', $item->id)->update([
            'slug' => $item->sku . Str::slug($item->name)
        ]);
    }
    return redirect()->back()->with('success', 'update product slug');
});

require __DIR__ . '/auth.php';

// Products
require __DIR__ . '/product.php';

// Accounts
require __DIR__ . '/account.php';

// Purchase
require __DIR__ . '/purchase.php';

// Purchase Return
require __DIR__ . '/purchaseReturn.php';

// Transfer
require __DIR__ . '/transfer.php';

// Sale Return
require __DIR__ . '/return.php';

// Reports
require __DIR__ . '/reports.php';

//Sales
require __DIR__ . '/sales.php';

//Pose Sale
require __DIR__ . '/pos.php';

//Quotation
require __DIR__ . '/quotation.php';

//People
require __DIR__ . '/people.php';

//Delivery
require __DIR__ . '/delivery.php';

//Review
require __DIR__ . '/review.php';

//Prescription
require __DIR__ . '/prescription.php';



// TestRoute
Route::post('/getData', [TestController::class, 'getData'])->name('get.data');


Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth']], function () {

    Route::post('/best-selling-products', [DashboardController::class, 'bestSellingProducts'])->name('best_selling_products');
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // check data for any table and colum
    Route::post('/check-data', [CheckDataController::class, 'checkData'])->name('check.data');
    Route::post('/check-brand-name', [CheckDataController::class, 'checkBrandName'])->name('check.brand_name');
    Route::post('/check-customer-email', [CheckDataController::class, 'checkCustomerEmail'])->name('check.customer_email');
    Route::post('/check-reseller-email', [CheckDataController::class, 'checkResellerEmail'])->name('check.reseller_email');

    // check data for any table and colum
    Route::post('/check-supplier-email', [CheckDataController::class, 'checkSupplierEmail'])->name('check.supplier_email');

    // Calender
    Route::resource('calendar', CalendarController::class);

    // System Settings
    Route::group(['prefix' => 'settings'], function () {

        Route::resource('tax', TaxRateController::class);
        Route::post('/tax-status', [TaxRateController::class, 'activeInactive'])
            ->name('tax.status');

        // Brand routes //
        Route::resource('brands', BrandController::class);
        Route::post('/brand-status', [BrandController::class, 'activeInactive'])->name('brand.status');
        Route::get('/brand-publish/{id}', [BrandController::class, 'Publish'])->name('brand.publish');
        Route::get('/brand-un-publish/{id}', [BrandController::class, 'UnPublish'])->name('brand.unpublish');
        Route::get('/brand-publish-eurasia/{id}', [BrandController::class, 'PublishForEurasia'])->name('brand.publish.eurasia');
        Route::get('/brand-un-publish-eurasia/{id}', [BrandController::class, 'UnPublishForEurasia'])->name('brand.unpublish.eurasia');

        // Category routes //
        Route::resource('categories', CategoryController::class);
        Route::get('/category-status/{id}', [CategoryController::class, 'status'])->name('category.status');
        Route::get('/category/create/csv', [CategoryController::class, 'importView'])->name('category.create_csv');
        Route::post('/category/save/csv', [CategoryController::class, 'importCategory'])->name('category.store_csv');
        Route::get('/category/download/csv', [CategoryController::class, 'downloadCSV'])->name('category.download_csv');

        Route::get('/category/special', [CategoryController::class, 'special'])->name('category.special');
        Route::get('/category/special_edit/{id}', [CategoryController::class, 'special_edit'])->name('category.special_edit');
        Route::put('special_update/{id}', [CategoryController::class, 'special_update'])->name('category.special_update');
        Route::post('/category/special-status', [CategoryController::class, 'activeInactive'])->name('category.special.status');

        Route::get('/category/home', [CategoryController::class, 'home'])->name('category.home');
        Route::get('/category/home_edit/{id}', [CategoryController::class, 'home_edit'])->name('category.home_edit');
        Route::put('/category/home_update/{id}', [CategoryController::class, 'home_update'])->name('category.home_update');
        Route::post('/home-status', [CategoryController::class, 'homeActiveInactive'])->name('category.home.status');

        //slider category
        Route::get('/category/slider-list', [CategoryController::class, 'sliderList'])->name('category.slider_list');

        Route::post('/category/slider-store', [CategoryController::class, 'sliderStore'])->name('category.slider_store');
        Route::get('/category/slider-edit/{id}', [CategoryController::class, 'sliderEdit'])->name('category.slider_edit');
        Route::put('/category/slider-update/{id}', [CategoryController::class, 'sliderUpdate'])->name('category.slider_update');
        Route::get('/category/slider-delete/{id}', [CategoryController::class, 'sliderDelete'])->name('category.slider_delete');

        Route::get('/category/slider-publish/{id}', [CategoryController::class, 'sliderPublish'])->name('category.slider_publish');
        Route::get('/category/slider-un-publish/{id}', [CategoryController::class, 'sliderUnPublish'])->name('category.slider_unpublish');

        //promo category
        Route::get('/category/promo-list', [CategoryController::class, 'promrList'])->name('category.promo_list');

        Route::post('/category/promo-store', [CategoryController::class, 'promoStore'])->name('category.promo_store');

        Route::get('/category/promo-edit/{id}', [CategoryController::class, 'promoEdit'])->name('category.promo_edit');

        Route::put('/category/promo-update/{id}', [CategoryController::class, 'promoUpdate'])->name('category.promo_update');

        Route::get('/category/promo-delete/{id}', [CategoryController::class, 'promoDelete'])->name('category.promo_delete');

        Route::get('/category/promo-publish/{id}', [CategoryController::class, 'promoPublish'])->name('category.promo_publish');

        Route::get('/category/promo-un-publish/{id}', [CategoryController::class, 'promoUnPublish'])->name('category.promo_unpublish');


        Route::get('/category-publish/{id}', [CategoryController::class, 'Publish'])->name('category.publish');
        Route::get('/category-un-publish/{id}', [CategoryController::class, 'UnPublish'])->name('category.unpublish');
        Route::get('/category-publish-eurasia/{id}', [CategoryController::class, 'PublishForEurasia'])->name('category.publish.eurasia');
        Route::get('/category-un-publish-eurasia/{id}', [CategoryController::class, 'UnPublishForEurasia'])->name('category.unpublish.eurasia');


        Route::post('/category-home-menu-order-update', [CategoryController::class, 'topMenuOrderUpdate'])->name('category.topMenuOrderUpdate');

        Route::resource('warehouses', WarehouseController::class);
        Route::post('/warehouses-status', [WarehouseController::class, 'activeInactive'])
            ->name('warehouse.status');

        Route::resource('sitesettings', SiteSettingDetailsController::class);
        Route::get('sitesettings_details/{id}', [SiteSettingDetailsController::class, 'sitesettingsDetails'])->name('site-settings.details');
        Route::get('site', [SiteSettingDetailsController::class, 'site'])->name('site');
        Route::post('siteupdate/{id}', [SiteSettingDetailsController::class, 'siteupdate'])->name('siteupdate');

        Route::resource('logo', LogoController::class);
        Route::resource('promo', PromoadsController::class);
        Route::post('/promo-status', [PromoadsController::class, 'activeInactive'])
            ->name('promo.status');

        Route::resource('expense_categories', ExpenseCategoryController::class);

        Route::resource('units', ProductUnitController::class);
        Route::post('/unit-status', [ProductUnitController::class, 'activeInactive'])
            ->name('unit.status');

        Route::resource('currencies', CurrencyController::class);
        Route::resource('customer_groups', CustomerGroupController::class);

        Route::resource('coupon', CouponController::class);
        Route::get('coupon-status/{id}', [CouponController::class, 'status'])->name('coupon.status');

        Route::resource('divisions', DivisionController::class);
        Route::resource('districts', DistrictController::class);
        Route::resource('areas', AreaController::class);

        Route::get('system_settings', [SystemSettingController::class, 'index'])->name('system_settings');
        Route::patch('system_settings/update/{id}', [SystemSettingController::class, 'update'])->name('system_settings.update');

        Route::resource('productcolor', ProductColorController::class);
        Route::get('productcolor-status/{id}', [ProductColorController::class, 'status'])->name('productcolor.status');
        Route::resource('productsize', ProductSizeController::class);
        Route::get('productsize-status/{id}', [ProductSizeController::class, 'status'])->name('productsize.status');


        //Packte Size route
        Route::resource('packetsize', PacketSizeController::class);
        Route::get('packetsize-status/{id}', [PacketSizeController::class, 'status'])->name('packetsize.status');
    });

    // Frontend
    Route::group(['prefix' => 'frontend'], function () {

        Route::resource('sliders', SliderController::class);
        Route::post('/slider-status', [SliderController::class, 'activeInactive'])
            ->name('slider.status');
        Route::resource('blogs', BlogController::class);
        Route::post('/blog-status', [BlogController::class, 'activeInactive'])
            ->name('blog.status');
        Route::resource('eutube', EuTubeController::class);
        Route::post('/eutube-status', [EuTubeController::class, 'activeInactive'])
            ->name('eutube.status');
        Route::resource('social_events', SocialEventController::class);
        Route::get('socialevents/{id}/{status}', [SocialEventController::class, 'activeInactive'])->name('socialevents.status');

        // for page routes //
        Route::get('page', [PageController::class, 'index'])->name('page');
        Route::get('page/create', [PageController::class, 'create'])->name('page.create');
        Route::get('page/{id}', [PageController::class, 'edit'])->name('page.edit');
        Route::post('page', [PageController::class, 'store'])->name('page.store');
        Route::put('page/{id}', [PageController::class, 'update'])->name('page.update');
        Route::delete('page/{id}', [PageController::class, 'delete'])->name('page.delete');
        Route::get('page-status/{id}/{status}', [PageController::class, 'activeInactive'])->name('page.status');

        // for Home page offer//
        Route::get('home-offer', [OfferController::class, 'index'])->name('homeoffer');
        Route::get('home-offer/create', [OfferController::class, 'create'])->name('homeoffer.create');
        Route::get('home-offer/{id}', [OfferController::class, 'edit'])->name('homeoffer.edit');
        Route::post('home-offer/store', [OfferController::class, 'store'])->name('homeoffer.store');
        Route::put('home-offer/{id}', [OfferController::class, 'update'])->name('homeoffer.update');
        Route::delete('home-offer/{id}', [OfferController::class, 'delete'])->name('homeoffer.delete');
        Route::get('home-offer-status/{id}/{status}', [OfferController::class, 'activeInactive'])->name('homeoffer.status');
    });

    // Pos
    Route::resource('poses', PosController::class);
    Route::get('settings', [PosController::class, 'settings'])->name('settings.add');

    // Notifications
    Route::resource('notifications', NotificationController::class);

    //redx api
    Route::get('redx/api/{districtName}', [RedxController::class, 'getAreasByDistrict'])->name('getAreasByDistrict');
    Route::post('redx/parcel_store', [RedxController::class, 'parcel_store'])->name('parcel_store');
});
Route::controller(FacebookController::class)->group(function () {

    Route::get('auth/facebook', 'redirectToFacebook')->name('auth.facebook');

    Route::get('auth/facebook/callback', 'handleFacebookCallback');
});

Route::get("/cookie-test", function () {
    return response("Cookie test")
        ->cookie("test_cookie", "test_value", 60);
});

Route::get("/cookie-raw-test", function () {
    $response = response("Raw cookie test");
    $response->headers->setCookie(new Symfony\Component\HttpFoundation\Cookie("raw_test", "raw_value", 0, "/"));
    return $response;
});
