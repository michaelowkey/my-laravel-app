<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Show registration page
    public function register()
    {
        return view('auth.registration');
    }

    // Handle registration
    public function registerSubmit(Request $request)
    {
        // Simulate successful registration
        return redirect('/login');
    }

    // Show login page
    public function login()
    {
        return view('auth.login');
    }

    // Handle login
    public function loginSubmit(Request $request)
    {
        // Simulate successful login
        return redirect('/about');
    }

    // Show about page
    public function about()
    {
        return view('auth.about');
    }
}