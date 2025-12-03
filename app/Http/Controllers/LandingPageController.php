<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingPageController
{
    public function index()
    {
        return view('user.dashboard');  // Mengarahkan ke view landing page
    }
}
