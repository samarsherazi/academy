<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictIpMiddleware
{
    private $restrictedIps = ['166.48.151.25','181.45.70.18']; // Add the IP addresses you want to allow

    public function handle(Request $request, Closure $next)
    {
        if (!in_array($request->ip(), $this->restrictedIps)) {
            // If the IP is not in the allowed list, return a forbidden response
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return $next($request);
    }
}

