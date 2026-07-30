<?php

namespace App\Providers;

use App\Domain\Pennant\Constants\FeatureNames;
use App\Models\AvailableFeature;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Laravel\Pennant\Feature;

class FeatureServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * Feature closures are evaluated lazily by Pennant the first time
     * Feature::active() is called — at that point the auth session is
     * already resolved, so $user is the authenticated User model instance.
     */
    public function boot(): void
    {
        foreach (FeatureNames::values() as $featureName) {
            Feature::define($featureName, function (?User $user) use ($featureName): bool {
                if (!$user) {
                    return false;
                }

                dd($user);

                return AvailableFeature::where('feature_name', $featureName)
                    ->where('is_active', true)
                    ->where(function ($query) use ($user) {
                        $query->orWhereJsonContains('user_ids', $user->id)
                            ->orWhereJsonContains('organization_ids', $user->organization_id)
                            ->orWhereJsonContains('company_ids', $user->company_id);
                    })
                    ->exists();
            });
        }
    }
}
