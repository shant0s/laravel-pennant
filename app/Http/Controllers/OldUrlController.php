<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Pennant\Feature;

class OldUrlController extends Controller
{
    public function index()
    {
        if(Feature::active('new-url')){
            return redirect('/new-url');
        }

        return view('url');
    }
}
