<?php

namespace App\Providers;

use App\Domain\Interfaces\FeatOneCreateActionInterface;
use App\Domain\Interfaces\FeatOneServiceInterface;
use App\Domain\Interfaces\FeatOneUpdateActionInterface;
use App\Domain\Interfaces\StoreFeatOneRequestInterface;
use App\Domain\Interfaces\UpdateFeatOneRequestInterface;
use App\Domain\Services\FeatOne\FeatOneCreateAction;
use App\Domain\Services\FeatOne\FeatOneService;
use App\Domain\Services\FeatOne\FeatOneUpdateAction;
use App\Http\Requests\StoreFeatOneRequest;
use App\Http\Requests\UpdateFeatOneRequest;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(FeatOneCreateActionInterface::class, FeatOneCreateAction::class);
        $this->app->bind(FeatOneUpdateActionInterface::class, FeatOneUpdateAction::class);
        $this->app->bind(FeatOneServiceInterface::class, FeatOneService::class);
        $this->app->bind(StoreFeatOneRequestInterface::class, StoreFeatOneRequest::class);
        $this->app->bind(UpdateFeatOneRequestInterface::class, UpdateFeatOneRequest::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void {}
}
