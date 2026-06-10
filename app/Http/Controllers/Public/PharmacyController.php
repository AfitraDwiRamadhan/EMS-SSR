<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class PharmacyController extends Controller
{
    public function index()
    {
        return view('pages.farmasi');
    }
}
