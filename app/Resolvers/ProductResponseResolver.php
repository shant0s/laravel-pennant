<?php

namespace App\Resolvers;

use Laravel\Pennant\Feature;
use App\Services\ProductResponseV1Service;
use App\Services\ProductResponseV2Service;

class ProductResponseResolver
{
    public function service()
    {

        /**
         * This resolver is no longer used.
         *
         * The V1/V2 service resolution has been moved to the Service Container
         * (AppServiceProvider) using interface binding. This removes the need
         * to inject and use ProductResponseResolver in controllers, allowing
         * controllers to depend directly on ProductServiceInterface.
         */
        return Feature::active('product-supplier-info')
            ? app(ProductResponseV2Service::class)
            : app(ProductResponseV1Service::class);
    }
}