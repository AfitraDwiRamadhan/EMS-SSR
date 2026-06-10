<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('pages.janji-dokter');
    }
}
