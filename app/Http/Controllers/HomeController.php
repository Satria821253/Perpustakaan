<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
     public function showBerandaFrom()
    {
        return view('Home.Beranda');
    }
}
