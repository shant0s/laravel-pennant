<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Pennant\Feature;

class ProductController extends Controller
{
    public function analytics(): JsonResponse
    {
        return response()->json([
            'message' => 'Product analytics data'
        ]);
    }
}
