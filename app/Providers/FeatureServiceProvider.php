<?php

namespace App\Providers;

use App\Domain\Pennant\Constants\FeatureNames;
use App\Models\AvailableFeature;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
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
        Feature::define(FeatureNames::FEAT_ONE_V1->value, function (?User $user) {
            $authenticatedUser = Auth::user();
            if (is_null($authenticatedUser)) {
                return false;
            }
            $authenticatedUser->load(['company', 'organization']);

            return AvailableFeature::where('feature_name', FeatureNames::FEAT_ONE_V1->value)
                ->where('is_active', true)
                ->where(function ($query) use ($authenticatedUser) {
                    $query->orWhereJsonContains('user_ids', $authenticatedUser->id)
                        ->orWhereJsonContains('organization_ids', $authenticatedUser->organization_id)
                        ->orWhereJsonContains('company_ids', $authenticatedUser->company_id);
                })
                ->exists();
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
            if (!File::exists($bindingsFile)) {
                continue;
            }
            $bindingConfig = require $bindingsFile;
            $bindings      = $bindingConfig['bindings'] ?? [];
            foreach ($bindings as $binding) {
                $interface      = $binding['interface'];
                $implementation = $binding['implementation'];
                $default        = $binding['default'];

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
            $folder      = $config['path'];
            $routeFile   = $folder.'/Routes/route.php';

            if (File::exists($routeFile)) {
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
        foreach ($featureFiles as $file) {
            $config      = require $file;
            $featureName = $config['feature'];
            $folder      = $config['path'];
            $viewsFolder = $folder.'/Views';

            if (!File::exists($viewsFolder)) {
                continue;
            }

            $this->loadViewsFrom($viewsFolder, $featureName);
        }
    }
}
