<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontServiceController extends Controller
{
    public function selectService(Request $req)
    {
        return view('services.category');
    }

    public function products(Request $req)
    {
        return view('services.items');
    }
}
