<?php

namespace App\Providers;

use App\Domain\Pennant\Constants\FeatureNames;
use App\Models\AvailableFeature;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;
use Laravel\Pennant\Middleware\EnsureFeaturesAreActive;

class FeatureServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->overrideBindings();
    }

    public function boot(): void
    {
        // foreach (FeatureNames::values() as $featureName) {
        //     Feature::define($featureName, function (?User $user) use ($featureName): bool {
        //         if (!$user) {
        //             return false;
        //         }

        //         return AvailableFeature::where('feature_name', $featureName)
        //             ->where('is_active', true)
        //             ->where(function ($query) use ($user) {
        //                 $query->orWhereJsonContains('user_ids', $user->id)
        //                     ->orWhereJsonContains('organization_ids', $user->organization_id)
        //                     ->orWhereJsonContains('company_ids', $user->company_id);
        //             })
        //             ->exists();
        //     });
        // }

        Feature::define(FeatureNames::FEAT_ONE_V1->value, function (?User $user) {
            $authenticatedUser = Auth::user();
            if (is_null($authenticatedUser)) {
                return false;
            }
            $authenticatedUser->load(['company', 'organization']);

            $exists =  AvailableFeature::where('feature_name', FeatureNames::FEAT_ONE_V1->value)
                ->where('is_active', true)
                ->where(function ($query) use ($authenticatedUser) {
                    $query->orWhereJsonContains('user_ids', $authenticatedUser->id)
                        ->orWhereJsonContains('organization_ids', $authenticatedUser->organization_id)
                        ->orWhereJsonContains('company_ids', $authenticatedUser->company_id);
                })
                ->exists();

            return $exists;
        });
        $this->loadFeatureViews();
        $this->loadFeatureRoutes();
    }

    private function overrideBindings(): void
    {
        $featureFiles = glob(app_path('Domain/Pennant/*/FeatName.php'));
        foreach ($featureFiles as $file) {
            $config       = require $file;
            $featureName  = $config['feature'];
            $folder       = $config['path'] ?? $config['folder'];
            $bindingsFile = $folder.'/Bindings.php';
            if (!file_exists($bindingsFile)) {
                continue;
            }
            $bindingConfig = require $bindingsFile;
            $bindings      = $bindingConfig['bindings'] ?? [];
            foreach ($bindings as $binding) {
                $interface      = $binding['interface'];
                $implementation = $binding['implementation'];
                $default        = $binding['default'];

                Log::info('interface: '.$interface.' implementation: '.$implementation.' default: '.$default);
                // Pass a Closure to bind().
                // It will only execute Feature::active() lazily when the interface is resolved.
                $this->app->bind($interface, function ($app) use ($default, $featureName, $implementation) {
                    if (Feature::active($featureName)) {
                        return $app->make($implementation);
                    }

                    return $app->make($default);
                });
            }
        }
    }

    private function loadFeatureRoutes(): void
    {
        $featureFiles = glob(app_path('Domain/Pennant/*/FeatName.php'));

        foreach ($featureFiles as $file) {
            $config      = require $file;
            $featureName = $config['feature'];
            $folder      = $config['path'] ?? $config['folder'];
            $routeFile   = $folder.'/Routes/route.php';

            if (file_exists($routeFile)) {
                Route::middleware([
                    'web',
                    EnsureFeaturesAreActive::using($featureName),
                ])->group($routeFile);
            }
        }
    }

    private function loadFeatureViews(): void
    {
        $featureFiles = glob(app_path('Domain/Pennant/*/FeatName.php'));
        // dd($featureFiles);
        foreach ($featureFiles as $file) {
            $config      = require $file;
            $featureName = $config['feature'];
            $folder      = $config['path'] ?? $config['folder'];
            $viewsFolder = $folder.'/Views';

            if (!file_exists($viewsFolder)) {
                continue;
            }

            $this->loadViewsFrom($viewsFolder, $featureName);
        }
    }
}
