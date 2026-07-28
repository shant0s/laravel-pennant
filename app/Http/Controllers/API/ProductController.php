<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Pennant\Feature;
use App\Models\Product;
use App\Contracts\ProductServiceInterface;

class ProductController extends Controller
{
    public function analytics(): JsonResponse
    {
        return response()->json([
            'message' => 'Product analytics data'
        ]);
    }

   

    public function analyticsV2(): JsonResponse
    {
        return response()->json([
            'message' => 'Product analytics V2 data'
        ]);
    }

    

    public function show( Product $product, ProductServiceInterface $service ): JsonResponse
    {
       
        return response()->json([
            'product' => $service->transform($product)
        ]);
    }
}
