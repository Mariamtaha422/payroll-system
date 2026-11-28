<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::get('loginRole') == 'adminRole') {
            return $next($request);
        }

        return redirect()->route('signin');
    }
}