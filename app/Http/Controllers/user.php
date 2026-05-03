<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class user extends Controller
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
    public function login()
    {
        return view('user.login');
    }

    public function signup()
    {
        return view('user.signup');
    }
}
