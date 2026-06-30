<?php

namespace App\Http\Controllers;

use Laravel\Pennant\Feature;

class HomeController extends Controller
{
    public function index()
    {
//        if (! Feature::active('new-feature')) {
//            abort(404);
//        }

        return view('home');
    }
}
