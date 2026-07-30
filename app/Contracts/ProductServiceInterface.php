<?php

namespace App\Contracts;

use App\Models\Product;

interface ProductServiceInterface
{
    public function transform(Product $product): array;
}