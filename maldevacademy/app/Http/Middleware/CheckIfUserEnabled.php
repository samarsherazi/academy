<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckIfUserEnabled
{
    public function handle(Request $request, Closure $next)
    {

        // Check if hte user is authenticated & if they are enabled
        if (Auth::check() && !Auth::user()->enabled) {
            return response()->view('partials.disabled');
        }

        return $next($request);
    }
}