<?php

namespace App\Resolvers;

use Laravel\Pennant\Feature;
use App\Services\ProductResponseV1Service;
use App\Services\ProductResponseV2Service;

class ProductResponseResolver
{
    public function service()
    {
        return Feature::active('product-supplier-info')
            ? app(ProductResponseV2Service::class)
            : app(ProductResponseV1Service::class);
    }
}