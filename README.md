# Laravel Pennant Feature Flags POC

## 1. Overview

This project is a Proof of Concept (POC) for using **Laravel Pennant** to manage database-backed feature flags.

The POC demonstrates how feature flags can be used for:

* Organization-scoped features
* Enabling and disabling features dynamically
* Route-level feature access control
* Legacy and new route switching
* V1 and V2 service implementation switching
* Gradual migration from legacy implementations to new implementations
* Safely rolling out new functionality to specific Organizations

The POC currently uses two feature flags:

| Feature                 | Scope        | Purpose                                          |
| ----------------------- | ------------ | ------------------------------------------------ |
| `product-analytics`     | Organization | Switch between legacy and new routes             |
| `product-supplier-info` | Organization | Switch between V1 and V2 service implementations |

The main idea is:

```text
Feature OFF
    ↓
Use legacy implementation

Feature ON
    ↓
Use new implementation
```

---

# 2. Laravel Pennant Installation

Install Laravel Pennant:

```bash
composer require laravel/pennant
```

Publish the Pennant migration:

```bash
php artisan vendor:publish --provider="Laravel\Pennant\PennantServiceProvider"
```

Run migrations:

```bash
php artisan migrate
```

Pennant stores feature states in the database.

---

# 3. Feature Definition

Feature definitions are registered in:

```text
app/Providers/AppServiceProvider.php
```

Example:

```php
Feature::define('product-analytics', fn () => false);
Feature::define('product-supplier-info', fn () => false);
```

The `false` value is the fallback state.

It means:

> If Pennant does not find a stored value for the feature and its Organization scope, the feature is considered disabled.

The actual enabled/disabled state is managed by Laravel Pennant's database store.

---

# 4. Organization Scope Resolver

File:

```text
app/Resolvers/OrganizationScopeResolver.php
```

For this POC, Organization ID `1` is used:

```php
<?php

namespace App\Resolvers;

use App\Models\Organization;

class OrganizationScopeResolver
{
    public function resolve(): ?Organization
    {
        return Organization::find(1);
    }
}
```

This is only for the POC.

In a real application, the Organization should normally be resolved from the authenticated user's Organization context.

---

# 5. Feature Scope Resolver

File:

```text
app/Resolvers/FeatureScopeResolver.php
```

The resolver determines which scope should be used when Pennant evaluates a feature.

Current implementation:

```php
<?php

namespace App\Resolvers;

class FeatureScopeResolver
{
    public function resolve(string $feature): mixed
    {
        return match ($feature) {
            'product-analytics',
            'product-supplier-info' =>
                app(OrganizationScopeResolver::class)->resolve(),

            default => auth()->user(),
        };
    }
}
```

Current mapping:

| Feature                 | Scope        |
| ----------------------- | ------------ |
| `product-analytics`     | Organization |
| `product-supplier-info` | Organization |

Both POC features use the Organization scope.

The `default => auth()->user()` is only a fallback for any other feature name. It is not used by the two features demonstrated in this POC.

---

# 6. How Feature Scope Works

When checking:

```php
Feature::active('product-analytics');
```

the application resolves:

```text
product-analytics
        ↓
FeatureScopeResolver
        ↓
OrganizationScopeResolver
        ↓
Organization #1
        ↓
Laravel Pennant
        ↓
features table
```

For `product-supplier-info`:

```text
product-supplier-info
        ↓
FeatureScopeResolver
        ↓
OrganizationScopeResolver
        ↓
Organization #1
        ↓
Laravel Pennant
        ↓
features table
```

Therefore, both features are evaluated against the current Organization.

---

# 7. Organization-Based Feature

To enable a feature for an Organization:

```php
Feature::for($organization)->activate('product-analytics');
```

To disable:

```php
Feature::for($organization)->deactivate('product-analytics');
```

Example:

```text
Organization #1
    ↓
product-analytics
    ↓
Enabled
```

The same approach is used for:

```php
Feature::for($organization)->activate('product-supplier-info');
```

and:

```php
Feature::for($organization)->deactivate('product-supplier-info');
```

---

# 8. FeatureScope Middleware

File:

```text
app/Http/Middleware/FeatureScope.php
```

The middleware checks the feature state before allowing a route to execute.

It supports two modes:

```text
enabled
disabled
```

## Enabled Mode

```text
Feature ON  → Allow route
Feature OFF → Block route
```

Example:

```php
->middleware('feature-scope:product-analytics,enabled');
```

## Disabled Mode

```text
Feature ON  → Block route
Feature OFF → Allow route
```

Example:

```php
->middleware('feature-scope:product-analytics,disabled');
```

## Default Mode

If no mode is provided:

```php
->middleware('feature-scope:product-analytics');
```

the middleware uses:

```text
enabled
```

Therefore, existing feature middleware behavior remains unchanged.

---

# 9. Middleware Implementation

Example:

```php
public function handle(
    Request $request,
    Closure $next,
    string $feature,
    string $mode = 'enabled'
): Response {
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
```

The middleware therefore supports both sides of a migration:

```text
enabled mode
    ↓
New route

disabled mode
    ↓
Legacy route
```

---

# 10. Middleware Registration

File:

```text
bootstrap/app.php
```

Register the middleware alias:

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'feature-scope' => FeatureScope::class,
    ]);
})
```

The route can then use:

```php
->middleware('feature-scope:feature-name')
```

Or specify the mode:

```php
->middleware('feature-scope:feature-name,enabled');
```

```php
->middleware('feature-scope:feature-name,disabled');
```

---

# 11. Admin Feature Controller

File:

```text
app/Http/Controllers/API/AdminFeatureController.php
```

The controller manages the Organization-level feature state.

## Enable Organization Feature

```php
public function enable(Organization $organization, string $feature)
{
    Feature::for($organization)->activate($feature);

    return response()->json([
        'message' => 'Feature enabled successfully.',
        'organization_id' => $organization->id,
        'feature' => $feature,
    ]);
}
```

## Disable Organization Feature

```php
public function disable(Organization $organization, string $feature)
{
    Feature::for($organization)->deactivate($feature);

    return response()->json([
        'message' => 'Feature disabled successfully.',
        'organization_id' => $organization->id,
        'feature' => $feature,
    ]);
}
```

These methods use:

```php
Feature::for($organization)
```

so the feature state is stored for the specific Organization.

---

# 12. Organization Admin Routes

File:

```text
routes/api.php
```

Enable:

```php
Route::get(
    '/admin/features/organization/enable/{organization}/{feature}',
    [AdminFeatureController::class, 'enable']
);

Route::get(
    '/admin/features/user/enable/{user}/{feature}',
    [AdminFeatureController::class, 'enableForUser']
);
```

Disable:

```php
Route::get(
    '/admin/features/organization/disable/{organization}/{feature}',
    [AdminFeatureController::class, 'disable']
);

Route::get(
    '/admin/features/user/disable/{user}/{feature}',
    [AdminFeatureController::class, 'disableForUser']
);
```

## Enable Organization #1

For `product-analytics`:

```http
GET /api/admin/features/organization/enable/1/product-analytics
```

For `product-supplier-info`:

```http
GET /api/admin/features/organization/enable/1/product-supplier-info
```

## Disable Organization #1

For `product-analytics`:

```http
GET /api/admin/features/organization/disable/1/product-analytics
```

For `product-supplier-info`:

```http
GET /api/admin/features/organization/disable/1/product-supplier-info
```

These endpoints are intended for the POC.

For production, use appropriate authorization and preferably `POST`/`PATCH` instead of `GET` for changing feature state.

---

# 13. Route-Level Feature Switching

The POC demonstrates how Pennant can gradually move an Organization from a legacy route to a new route.

Feature:

```text
product-analytics
```

Routes:

```text
Legacy:
/products/analytics

New:
/products/analytics/v2
```

The feature state controls which route is available.

---

# 14. Legacy Route

File:

```text
routes/api.php
```

```php
Route::get(
    '/products/analytics',
    [ProductController::class, 'analytics']
)->middleware('feature-scope:product-analytics,disabled');
```

Because the middleware uses `disabled` mode:

```text
product-analytics OFF → Legacy route accessible
product-analytics ON  → Legacy route blocked
```

This allows the legacy route to remain available while the new implementation is being rolled out.

---

# 15. New Route

```php
Route::get(
    '/products/analytics/v2',
    [ProductController::class, 'analyticsV2']
)->middleware('feature-scope:product-analytics,enabled');
```

Because the middleware uses `enabled` mode:

```text
product-analytics ON  → New route accessible
product-analytics OFF → New route blocked
```

---

# 16. Route Switching Behavior

## Feature OFF

```text
Organization #1
product-analytics = OFF

/products/analytics
        ↓
✅ Accessible

/products/analytics/v2
        ↓
❌ 403 Forbidden
```

## Feature ON

```text
Organization #1
product-analytics = ON

/products/analytics
        ↓
❌ 403 Forbidden

/products/analytics/v2
        ↓
✅ Accessible
```

The routes do not need to be changed when enabling or disabling the feature.

Only the Pennant feature state changes.

This makes the feature flag useful as a rollout and rollback mechanism.

---

# 17. V1 / V2 Service Switching

The second POC use case is implementation switching using:

```text
product-supplier-info
```

The route itself remains available:

```php
Route::get(
    '/products/{product}',
    [ProductController::class, 'show']
);
```

The feature flag determines which service implementation is used.

```text
product-supplier-info OFF
        ↓
ProductResponseV1Service

product-supplier-info ON
        ↓
ProductResponseV2Service
```

Conceptually:

```text
/products/{product}
        ↓
ProductServiceInterface
        ↓
product-supplier-info
        ↓
   ┌─────────────┐
   │             │
  OFF           ON
   │             │
   ▼             ▼
  V1             V2
Service        Service
```

The route continues to work in both cases.

Only the underlying implementation changes.

---

# 18. Difference Between Route and Service Feature Flags

There are two different patterns in this POC.

## Route Access Control

Feature:

```text
product-analytics
```

The feature determines whether a route is accessible.

```text
Feature OFF → Legacy route
Feature ON  → New route
```

Middleware is used.

## Service Implementation Switching

Feature:

```text
product-supplier-info
```

The route is always accessible.

The feature determines which implementation is used.

```text
Feature OFF → V1 Service
Feature ON  → V2 Service
```

Middleware is not required.

---

# 19. Testing `product-analytics` — Feature OFF

Disable the feature:

```http
GET /api/admin/features/organization/disable/1/product-analytics
```

Test legacy route:

```http
GET /api/products/analytics
```

Expected:

```text
200 OK
```

Test new route:

```http
GET /api/products/analytics/v2
```

Expected:

```text
403 Forbidden
```

Result:

```text
Feature OFF

Legacy → ✅
New    → ❌
```

---

# 20. Testing `product-analytics` — Feature ON

Enable the feature:

```http
GET /api/admin/features/organization/enable/1/product-analytics
```

Test legacy route:

```http
GET /api/products/analytics
```

Expected:

```text
403 Forbidden
```

Test new route:

```http
GET /api/products/analytics/v2
```

Expected:

```text
200 OK
```

Result:

```text
Feature ON

Legacy → ❌
New    → ✅
```

---

# 21. Testing `product-supplier-info`

The feature controls which service implementation is selected.

## Feature OFF

Disable:

```http
GET /api/admin/features/organization/disable/1/product-supplier-info
```

Expected:

```text
/products/{product}
        ↓
ProductResponseV1Service
```

## Feature ON

Enable:

```http
GET /api/admin/features/organization/enable/1/product-supplier-info
```

Expected:

```text
/products/{product}
        ↓
ProductResponseV2Service
```

The route itself remains accessible in both cases.

---

# 22. Checking Feature State

## Current Resolved Scope

```php
Feature::active('product-analytics');
```

This uses the application's configured feature scope resolution.

For `product-analytics`, the `FeatureScopeResolver` returns the Organization resolved by `OrganizationScopeResolver`.

The same applies to:

```php
Feature::active('product-supplier-info');
```

## Explicit Organization

You can also explicitly check a feature for an Organization:

```php
Feature::for($organization)->active('product-analytics');
```

Or:

```php
Feature::for($organization)->active('product-supplier-info');
```

---

# 23. Useful Pennant Artisan Commands

List Pennant-related commands:

```bash
php artisan list pennant
```

Purge a specific feature:

```bash
php artisan pennant:purge product-analytics
```

For the second feature:

```bash
php artisan pennant:purge product-supplier-info
```

Purge feature values:

```bash
php artisan pennant:purge
```

Use purge carefully because it removes stored feature values.

---

# 24. Feature Purging After Migration

When a feature has been permanently migrated to the new implementation and rollback is no longer required:

```bash
php artisan pennant:purge product-analytics
```

Typical cleanup:

```text
1. Enable the new implementation for all required Organizations
2. Monitor the new implementation
3. Remove the legacy route or V1 implementation
4. Remove Feature::define()
5. Remove the feature-specific resolver mapping
6. Purge Pennant feature values
```

For example, after `product-analytics` has permanently moved to the new route, the old route and its feature-specific logic can be removed.

Do not purge the feature while it is still being used as a rollback mechanism.

---

# 25. Production Rollout Strategy

The recommended production rollout is:

```text
POC
 ↓
Test
 ↓
Deploy V1 + V2
 ↓
Enable feature for selected Organizations
 ↓
Monitor
 ↓
Gradually enable for more Organizations
 ↓
Enable for everyone
 ↓
Monitor and stabilize
 ↓
Remove legacy implementation
 ↓
Remove legacy route
 ↓
Remove feature flag
```

During migration:

```text
Feature ON
    ↓
New implementation

Feature OFF
    ↓
Legacy implementation
```

This provides a simple rollback mechanism.

---

# 26. Final Architecture

```text
                         Request
                            │
                            ▼
                  FeatureScope Middleware
                            │
                            ▼
                   FeatureScopeResolver
                            │
                 ┌──────────┴──────────┐
                 │                     │
        product-analytics     product-supplier-info
                 │                     │
                 └──────────┬──────────┘
                            │
                            ▼
                OrganizationScopeResolver
                            │
                            ▼
                       Organization
                            │
                            ▼
                     Laravel Pennant
                            │
                            ▼
                      Database Store
                            │
                 ┌──────────┴──────────┐
                 │                     │
                OFF                   ON
                 │                     │
                 ▼                     ▼
              Legacy                   New
           Implementation         Implementation
```

---

