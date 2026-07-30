<?php

namespace App\Providers;

use App\Contracts\ProductServiceInterface;
use App\Resolvers\FeatureScopeResolver;
use App\Services\ProductResponseV1Service;
use App\Services\ProductResponseV2Service;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Required only for implementation switching (V1/V2).
        // Even when using database-backed feature flags, the application
        // still needs to know which implementation to resolve at runtime.
        // $this->app->bind(
        //     ProductServiceInterface::class,
        //     function () {
        //         $scope = app(FeatureScopeResolver::class)
        //             ->resolve('product-supplier-info');

        //         return Feature::for($scope)->active('product-supplier-info')
        //             ? app(ProductResponseV2Service::class)
        //             : app(ProductResponseV1Service::class);
        //     }
        // );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
