<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Pennant\Feature;

class NewUrlController extends Controller
{
    public function index(){

        if(Feature::active('new-url')){
            return view('url');
        }

        return redirect('/old-url');
    }
}
