<?php

namespace App\Http\Middleware;

use App\Resolvers\FeatureScopeResolver;
use Closure;
use Illuminate\Http\Request;
use Laravel\Pennant\Feature;
use Symfony\Component\HttpFoundation\Response;

class FeatureScope
{
    public function handle(Request $request, Closure $next, string $feature, string $mode = 'enabled' ): Response 
    {
        $scope = app(FeatureScopeResolver::class)->resolve($feature);

        
        $active = Feature::for($scope)->active($feature);

        if ($mode === 'enabled' && ! $active) {
            return response()->json([
                'message' => 'This feature is not available.',
                'feature' => $feature,
            ], 403);
        }

        if ($mode === 'disabled' && $active) {
            return response()->json([
                'message' => 'This route is no longer available.',
                'feature' => $feature,
            ], 403);
        }

        return $next($request);
    }
}