<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\User;
use App\Models\Subscription;
use App\Models\IpLogging;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    // protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return response()
            ->view('auth.login')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

    protected function authenticated(Request $request, $user)
    {
        // Update user's IP address and session id
        $user->ip_address = $request->ip();
        $user->session_id = session()->getId();
        $user->save();
    
        // Check if the user has an active subscription
        if ($this->checkSubscriptionStatus()) {
            // Redirect to the main route if the subscription is active
            return redirect(RouteServiceProvider::HOME);
        } else {
            // Redirect to the pricing route if the subscription is not active
            return redirect('/pricing');
        }
    }
    

    private function checkSubscriptionStatus() {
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

    public function logout(Request $request)
    {
        Auth::user()->logoutFromSSO();
        $this->guard()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        if ($response = $this->loggedOut($request)) {
            return $response;
        }
        return $request->wantsJson()
            ? new JsonResponse([], 204)
            : redirect('/');
    }
    
}
