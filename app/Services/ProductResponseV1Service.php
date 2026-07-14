<?php

namespace App\Services;

use App\Contracts\ProductServiceInterface;
use App\Models\Product;

class ProductResponseV1Service implements ProductServiceInterface
{
    public function transform(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->price,
        ];
    }
}