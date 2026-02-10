<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        if ($request->username === 'aldmic' && $request->password === '123abc123') {
            Session::put('logged_in', true);
            return redirect('/movies')->with('success', __('app.login_success'));
        }

        return back()->with('error', __('app.login_error'));
    }

    public function logout()
    {
        Session::flush();
        return redirect('/login')->with('success', __('app.logout_success'));
    }
}
