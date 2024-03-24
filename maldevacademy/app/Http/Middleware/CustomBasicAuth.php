<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomBasicAuth
{
    public function handle(Request $request, Closure $next)
    {
        $username = 'malacad10';
        $password = 'malacad123!!!';

        if($request->getUser() != $username || $request->getPassword() != $password) {
            return response()->view('errors.401', [], 401)
                             ->withHeaders(['WWW-Authenticate' => 'Basic']);
        }

        return $next($request);
    }
}