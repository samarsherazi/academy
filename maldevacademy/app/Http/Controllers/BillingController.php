<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\BusinessInformation;

class BillingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function billingView(Request $request){
        $user_id = auth()->user()->id;
    
        // Retrieve all subscriptions for the authenticated user
        $subscriptions = Subscription::where('user_id', $user_id)
            ->orderByDesc('created_at')
            ->get();

        // Retrieve all transactions for the authenticated user
        $transactions = Transaction::where('user_id', $user_id)
        ->where('amount', '!=', 0.0)
        ->orderByDesc('created_at')
        ->get();

        // If the user has no subscriptions & no transactions just return this view
        if($subscriptions->isEmpty() && $transactions->isEmpty()){
            return view('unsubscribedBilling');
        }
        
        // Find the latest subscription
        $latestSubscription = $subscriptions->first();

        if($latestSubscription->is_refunded){
            return view('unsubscribedBilling');
        }

        $latestBillingDetails = null; // Init as null just in case
        if ($latestSubscription) {
            // Retrieve the latest billing details based on the latest subscription
            $latestBillingDetails = Transaction::where('user_id', $user_id)
                ->where('subscription_id', $latestSubscription->subscription_id)
                ->orderByDesc('created_at')
                ->first();
        }

        $businessInformation = BusinessInformation::where('user_id', $user_id)->first();

        // If the user has a corporate subscription
        if ($latestSubscription->manual_invoice) {
            return view('corporateBilling', [
                'subscriptions' => $subscriptions,
                'transactions' => $transactions,
                'latestSubscription' => $latestSubscription,
            ]);
        }
    
        return view('billing', [
            'subscriptions' => $subscriptions,
            'transactions' => $transactions,
            'latestSubscription' => $latestSubscription,
            'latestBillingDetails' => $latestBillingDetails,
            'businessInformation' => $businessInformation,
        ]);
    }
}
