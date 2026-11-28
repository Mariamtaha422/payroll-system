<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class SalaryEditorRole
{
    public function handle(Request $request, Closure $next)
    {
        if (Session::get('loginRole') == 'salaryEditorRole') {
            return $next($request);
        }

        return redirect()->route('signin');
    }
}