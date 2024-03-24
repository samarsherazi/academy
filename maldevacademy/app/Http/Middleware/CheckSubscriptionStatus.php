<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Subscription;

class CheckSubscriptionStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if ($this->checkSubscriptionStatus()) {
            return $next($request);
        }

        // User does not have a valid subscription, return a 401 Forbidden JSON response
        return response()->json(['error' => "You need an active subscription to access this resource."], 401);
    }

    private function checkSubscriptionStatus()
    {
        if (auth()->check()) {
            $user = auth()->user();
            $today = now()->toDateTimeString();

            $subscription = Subscription::where('user_id', $user->id)
            ->where('subscription_expiry_date', '>', $today)
            ->orderBy('created_at', 'desc')
            ->first();

            return $subscription ? true : false;
        }

        // User is not authenticated, assume they are not subscribed
        return false;
    }
    
}
