<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Subscription;
use Aws\SecretsManager\SecretsManagerClient;
use Aws\Exception\AwsException;

// This controller handles all the unauth views
class UnauthController extends Controller
{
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

    public function main()
    {
        return view('main');
    }

    public function search()
    {
        return view('search');
    }

    public function tos()
    {
        return view('tos');
    }

    public function faq()
    {
        return view('faq');
    }

    public function guide()
    {
        return view('guide');
    }

    public function updates()
    {
        return view('updates');
    }


    public function pricing()
    {
        $isSubscriptionActive = $this->checkSubscriptionStatus();
        if($isSubscriptionActive){
            return redirect('/');
        } else{
            
            $paymentToken = Str::random(40);
            session(['payment_token' => $paymentToken]);

            return view('pricing', ['paymentToken' => $paymentToken]);
        }
        
    }
}
