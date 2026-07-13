<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;
use Tests\Feature\UserListTest;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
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
