<?php

namespace App\Http\Middleware;

use App\Resolvers\FeatureScopeResolver;
use Closure;
use Illuminate\Http\Request;
use Laravel\Pennant\Feature;
use Symfony\Component\HttpFoundation\Response;

class FeatureScope
{
    public function handle(Request $request, Closure $next, string $feature ): Response 
    {
        $scope = app(FeatureScopeResolver::class)->resolve($feature);

        if (! $scope || ! Feature::for($scope)->active($feature)) {
            abort(403, 'Feature is not enabled.');
        }

        return $next($request);
    }
}