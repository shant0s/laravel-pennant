<?php

namespace App\Resolvers;

use App\Models\User;
use Laravel\Pennant\Feature;

class FeatureScopeResolver
{
    public function resolve(string $feature): mixed
    {
        return match ($feature) {
            'product-analytics' => app(OrganizationScopeResolver::class)->resolve(),
            'product-supplier-info' => app(OrganizationScopeResolver::class)->resolve(),

            // 'product-new' => auth()->user(),

            default => auth()->user(),
        };
    }
}