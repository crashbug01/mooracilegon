<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class auth extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            session(['user' => $user]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid credentials.');
    }

    public function logout()
    {
        session()->forget('user');
        return redirect('/login');
    }

    public function dashboard()
    {
        return view('dashboard');
    }
}
