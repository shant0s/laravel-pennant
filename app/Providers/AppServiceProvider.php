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

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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

        //middleare case
        Feature::define('product-analytics', function (User $user) {
            return (bool) $user->is_admin;
        });

        //resolver case of update old function
        Feature::define('product-supplier-info', function (User $user) {
            return (bool) $user->is_admin;
        });
    }
}
