<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->with(['organization', 'company'])
            ->latest('id')
            ->get([
                'id',
                'name',
                'email',
                'organization_id',
                'company_id',
                'created_at',
            ]);

        return view('users', [
            'users' => $users,
        ]);
    }
}
