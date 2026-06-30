<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Pennant\Feature;

class UserController extends Controller
{
    public function show(): JsonResponse
    {
        $user = [
            'id' => 1,
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
        ];

        if (Feature::active('multiple-roles')) {
            $user['role'] = [
                'Administrator',
                'Editor',
            ];
        } else {
            $user['role'] = 'Administrator';
        }

        return response()->json($user);
    }
}
