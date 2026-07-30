<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Laravel\Pennant\Feature;
use Symfony\Component\HttpFoundation\Response;

class ControllerOverrideMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Get all defined Pennant features
        $features = Feature::all();

        foreach ($features as $featureName => $isActive) {
            if ($isActive) {
                // Resolve the feature name (enum value) to its directory name
                $file = app_path('Domain/Pennant/'.Str::studly($featureName).'/FeatName.php');

                if (!File::exists($file)) {
                    continue;
                }
                $config            = require $file;
                $featureName       = $config['feature'];
                $folder            = $config['path'] ?? $config['folder'];
                $overrideRouteFile = $folder.'/Routes/RoutesToOverride.php';

                if (!File::exists($overrideRouteFile)) {
                    continue;
                }

                $currentRoute = $request->route();
                if (!$currentRoute) {
                    continue;
                }
                $currentRouteName = $currentRoute->getName();

                $routeConfig = require $overrideRouteFile;
                $routes      = $routeConfig['routes'] ?? [];

                foreach ($routes as $route) {
                    if ($currentRouteName === $route['route_name']) {
                        $controllerClass = $route['controller'];
                        $actionMethod    = $route['action'];
                        $targetAction    = "{$controllerClass}@{$actionMethod}";

                        // Update the route action target
                        $request->route()->setAction(array_merge($request->route()->getAction(), [
                            'uses'       => $targetAction,
                            'controller' => $targetAction,
                        ]));

                        // Dispatch the controller via app()->call()
                        $controllerInstance = app($controllerClass);

                        $result = app()->call([$controllerInstance, $actionMethod]);

                        // Convert View/Array/String into a valid Response if needed
                        return $result instanceof Response
                            ? $result
                            : response($result);
                    }
                }
            }
        }

        return $next($request);
    }
}
