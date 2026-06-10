<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\EmsRegistrationBatch;

class HomeController extends Controller
{
    public function index()
    {
        $activeBatch = EmsRegistrationBatch::where('is_active', true)->first();
        return view('pages.home', compact('activeBatch'));
    }
}
