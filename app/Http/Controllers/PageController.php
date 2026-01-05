<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('dashboard');
    }
    public function form()
    {
        return view('form');
    }
    public function table()
    {
        return view('table');
    }
}
