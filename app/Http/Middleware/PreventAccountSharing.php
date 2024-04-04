<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PreventAccountSharing
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->session_id && session()->getId() !== $user->session_id) {
            Auth::logout();
            return redirect('login')->with('message', 'You have been logged out. Please sign in again.');
        }

        if ($user && session()->getId() !== $user->session_id) {
            $user->session_id = session()->getId();
            $user->save();
        }

        return $next($request);
    }
}