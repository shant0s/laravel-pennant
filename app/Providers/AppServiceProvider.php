<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;
use App\Resolvers\FeatureScopeResolver;
use App\Contracts\ProductServiceInterface;
use App\Services\ProductResponseV1Service;
use App\Services\ProductResponseV2Service;
use Illuminate\Support\Facades\DB;
use App\Resolvers\OrganizationScopeResolver;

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
        $this->app->bind(
        ProductServiceInterface::class,
        function () {
            $scope = app(FeatureScopeResolver::class)
            ->resolve('product-supplier-info');

            return Feature::for($scope)->active('product-supplier-info')
                ? app(ProductResponseV2Service::class)
                : app(ProductResponseV1Service::class);
        }
    );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Auth::onceUsingId(1);

        // Register the available feature flags with a disabled default state.
        // The actual enabled/disabled status is managed by Laravel Pennant's
        // database store for the configured Organization scope.
        //Why false? If Pennant does not find a stored value for this feature and organization, treat the feature as disabled.
        //Tell Pennant that product-analytics is a feature that exists and define its fallback behavior.
        Feature::define('product-analytics', fn () => false);
        Feature::define('product-supplier-info', fn () => false);
       
    }
}
