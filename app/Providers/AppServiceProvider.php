<?php

namespace App\Providers;

use App\Livewire\Pulse\AppExceptions;
use App\Livewire\Pulse\ExceptionsByApp;
use App\Models\Product;
use App\Models\ProductPrice;
use App\Repositories\BulkCategoryImportRepository;
use App\Repositories\Contracts\BulkCategoryImportRepositoryInterface;
use App\Observers\ProductObserver;
use App\Observers\ProductPriceObserver;
use App\Repositories\Contracts\CustomerRefundRepositoryInterface;
use App\Repositories\Contracts\GenericRepositoryInterface;
use App\Repositories\Contracts\MedicineProductRepositoryInterface;
use App\Repositories\Contracts\MedicinePurchaseRepositoryInterface;
use App\Repositories\Contracts\ProductFormRepositoryInterface;
use App\Repositories\CustomerRefundRepository;
use App\Repositories\GenericRepository;
use App\Repositories\MedicineProductRepository;
use App\Repositories\MedicinePurchaseRepository;
use App\Repositories\ProductFormRepository;
use EurasiaCore\Repositories\InventoryReportRepository;
use EurasiaCore\Repositories\RepositoryInterfaces\InventoryReportRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Laravel\Pulse\Facades\Pulse;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            \App\Repositories\Contracts\ActivityLogRepositoryInterface::class,
            \App\Repositories\ActivityLogRepository::class
        );
        $this->app->bind(\App\Repositories\Contracts\BrandRepositoryInterface::class, \App\Repositories\BrandRepository::class);
        $this->app->bind(BulkCategoryImportRepositoryInterface::class, BulkCategoryImportRepository::class);
        $this->app->bind(CustomerRefundRepositoryInterface::class, CustomerRefundRepository::class);
        $this->app->bind(
            \App\Repositories\Contracts\ExtraDeliveryChargeRepositoryInterface::class,
            \App\Repositories\ExtraDeliveryChargeRepository::class
        );
        $this->app->bind(GenericRepositoryInterface::class, GenericRepository::class);
        $this->app->bind(ProductFormRepositoryInterface::class, ProductFormRepository::class);
        $this->app->bind(MedicineProductRepositoryInterface::class, MedicineProductRepository::class);
        $this->app->bind(MedicinePurchaseRepositoryInterface::class, MedicinePurchaseRepository::class);
        $this->app->bind(
            \App\Repositories\RepositoryInterfaces\PurchaseRepositoryInterface::class,
            \App\Repositories\PurchaseRepository::class,
        );
        $this->app->singleton(
            InventoryReportRepositoryInterface::class,
            InventoryReportRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // Model::preventLazyLoading(! app()->isProduction());

        if (str_contains(\Config::get('app.url'), 'https://')) {
			\URL::forceScheme('https');
		}
		Paginator::useBootstrap();

        ProductPrice::observe(ProductPriceObserver::class);
        Product::observe(ProductObserver::class);

        Gate::define('viewPulse', fn ($user = null) => (bool) config('pulse.enabled') && (bool) $user?->hasRole('SuperAdmin'));

        Livewire::component('pulse.exceptions-by-app', ExceptionsByApp::class);
        Livewire::component('pulse.app-exceptions', AppExceptions::class);

        // Pulse::user(fn ($user) => [
        //     'name' => $user->name,
        //     'extra' => $user->email,
        //     'avatar' => $user->profile_photo_url,
        // ]);
    }
}
