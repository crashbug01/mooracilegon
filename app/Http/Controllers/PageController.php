<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function homepage()
    {
        return view('user.homepage');
    }

    public function information()
    {
        return view('user.information');
    }

    public function contact()
    {
        return view('user.contact');
    }
}
