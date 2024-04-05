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

    public function getSecret()
    {
        $secretName = "ENV_Secret";
        $region = "us-east-1";

        $client = new SecretsManagerClient([
            'version' => 'latest',
            'region'  => $region
        ]);

        try {
            $result = $client->getSecretValue([
                'SecretId' => $secretName,
                'VersionStage' => 'AWSCURRENT', // VersionStage defaults to AWSCURRENT if unspecified
            ]);

            if (isset($result['SecretString'])) {
                $secret = $result['SecretString'];
                // Your code goes here to handle the retrieved secret
                return response()->json(['secret' => $secret]);
            } else {
                // SecretBinary is not set, you can handle it as per your requirement
                return response()->json(['error' => 'Secret not found']);
            }
        } catch (AwsException $e) {
            // Catch any errors and handle them appropriately
            return response()->json(['error' => $e->getMessage()]);
        }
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
