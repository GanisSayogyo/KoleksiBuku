<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CheckLogin
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // simpan data user ke session
        Session::put('user_name', Auth::user()->name);
        Session::put('user_email', Auth::user()->email);

        return $next($request);
    }
}