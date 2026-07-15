<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;
use Tests\Feature\UserListTest;
use App\Contracts\ProductServiceInterface;
use App\Services\ProductResponseV1Service;
use App\Services\ProductResponseV2Service;
use Illuminate\Support\Facades\DB;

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
            return Feature::active('product-supplier-info')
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

        Feature::define('new-user-interface', fn (User $user) => (bool) $user->is_admin);

        Feature::define('new-url', fn (User $user) => !$user->is_admin);

        Feature::define('multiple-roles', fn (User $user) => (bool) $user->is_admin);

        // Register available feature names.
        // Feature access and state are managed by the database.
        DB::table('features')
        ->select('name')
        ->distinct()
        ->pluck('name')
        ->each(function ($featureName) {
            Feature::define($featureName, fn () => false);
        });
    }
}
