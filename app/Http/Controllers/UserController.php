<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Laravel\Pennant\Feature;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->latest('id')
            ->get(['id', 'name', 'email', 'is_admin', 'created_at']);

        if(Feature::active('new-user-interface')){
            return view('updated_ui_users', [
                'users' => $users,
            ]);
        }

        return view('users', [
            'users' => $users,
        ]);
    }
}
