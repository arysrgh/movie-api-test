<?php

namespace App\Http\Middleware;

use Closure;
use Session;

class CustomAuth
{
    public function handle($request, Closure $next)
    {
        if (!Session::get('logged_in')) {
            return redirect('/login')->with('error', 'Please login first');
        }

        return $next($request);
    }
}
