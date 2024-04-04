<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Subscription;
use App\Models\Transaction;
use App\Models\BusinessInformation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    private $baseEndpoint;
    private $apiKey;
    private $webhookSecretMain;

    public function __construct()
    {
        $this->middleware('auth', ['except' => ['handleWebhook',]]);

        $this->baseEndpoint = env('PADDLE_API_ENDPOINT');
        $this->apiKey = env('PADDLE_API_KEY');
        $this->webhookSecretMain = env('PADDLE_WEBHOOK_SECRET');
    }

    public function validateLifetimePlanView(){
        $user = Auth::user();

        // If the user is already validated as a lifetime member, redirect to pricing
        if($user->lifetime_member){
            return redirect('/pricing');
        }
        return view('validateLifetimePlan');
    }

    public function validateLifetimePlan(Request $request) {
        $email = $request->input('email');
        $password = $request->input('password');
    
        // Prepare the data to be sent as JSON
        $data = [
            'email' => $email,
            'password' => $password
        ];
    
        $client = new Client();
    
        $response = $client->post('https://maldevacademy.com/api/validate-credentials', [
            'headers' => [
                'Content-Type' => 'application/json',
                'User-Agent' => 'Maldev Academy Code Search',
            ],
            'json' => $data,
            'http_errors' => false, // Prevent Guzzle from throwing exceptions on HTTP errors
        ]);
    
        $statusCode = $response->getStatusCode();
        $apiResponse = json_decode($response->getBody()->getContents());

        // Extract message and discount
        $message = $apiResponse->message ?? 'An unexpected error occurred. Contact support.'; // Fallback if message is not set
        $discount = $apiResponse->discount ?? false; // Fallback if discount is not set
    
        if ($statusCode === 200) {
            if ($discount) {
                $user = Auth::user();
                if ($user) {
                    $user->lifetime_member = true;
                    $user->save();

                    return redirect()->route('pricing')
                                    ->with('successMessage', 'You are now eligible to purchase the Loyalty Plan.');
                }
            } else {
                return back()->with('errorMessage', $message);
            }
        } elseif ($statusCode >= 400 && $statusCode < 500) {
            return back()->with('errorMessage', $message);
        } elseif ($statusCode >= 500) {
            // Handle server errors (5XX)
            return back()->with('errorMessage', $message);
        } else {
            // Handle other unexpected statuses
            return back()->with('errorMessage', "An unexpected error occurred. Please contact support.");
        }
    }    


    public function paymentSuccessView(Request $request)
    {
        $token = $request->query('token');

        // Check if the token matches and is not expired
        if ($token !== session('payment_token')) {
            // Token doesn't match or is missing, redirect away
            return redirect('/pricing');
        }

        // Clear the session variable
        session()->forget('payment_token');

        // Continue to show the payment success view
        return view('success');
    }

    private function getLatestSubscription($user_id){
        $latestSubscription = Subscription::where('user_id', $user_id)
        ->orderByDesc('created_at')
        ->first();

        return $latestSubscription;
    }

    private function verifySignature(Request $request)
    {
        // Use the webhook secret key from your class property
        $webhookSecret = $this->webhookSecretMain;
    
        // Get the Paddle-Signature header from the request
        $paddleSignature = $request->header('Paddle-Signature');
    
        // Split the header to get the timestamp and signature
        $signatureParts = explode(';', $paddleSignature);
        $timestamp = '';
        $signature = '';
    
        foreach ($signatureParts as $part) {
            list($key, $value) = explode('=', $part);
            if ($key == 'ts') {
                $timestamp = $value;
            } elseif ($key == 'h1') {
                $signature = $value;
            }
        }
    
        // Build the signed payload
        $signedPayload = $timestamp . ':' . $request->getContent();
    
        // Compute the HMAC of the signed payload
        $computedSignature = hash_hmac('sha256', $signedPayload, $webhookSecret);
    
        // Compare the computed signature with the one from the header using hash_equals
        if (hash_equals($computedSignature, $signature)) {
            return true;
        } else {
            return false;
        }
    }

    private function handleRecurringSubscription($transactionData, $origin){
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }

        $latestSubscription = $this->getLatestSubscription($user_id);

        // Convert the ISO 8601 timestamps to MySQL timestamp format using Carbon
        $startsAt = Carbon::parse($transactionData['billing_period']['starts_at']);
        $startsAtNormalized = $startsAt->toDateTimeString();
    
        $endsAt = Carbon::parse($transactionData['billing_period']['ends_at']);
        $subscriptionExpiryDate = $endsAt->toDateTimeString();
        

        if ($latestSubscription) {
            // Update specific fields in the latest subscription record
            $latestSubscription->starts_at = $startsAtNormalized;
            $latestSubscription->subscription_expiry_date = $subscriptionExpiryDate;
            $latestSubscription->save();
        }

        $addNewTransaction = $this->handleTransactionCompleted($transactionData, $origin);

        if($addNewTransaction){
            return response('Transcation handled', 200);
        }

    }
    

    // Extracts plan information, transaction ID & card information
    private function handleTransactionCompleted($transactionData, $origin)
    {
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }
    
        $subscription_id = $transactionData['subscription_id'];
        
        try {
            // Check if the necessary keys exist before accessing them
            if (isset($transactionData['payments'][0]['method_details']['card']['last4']) &&
                isset($transactionData['payments'][0]['method_details']['card']['expiry_year']) &&
                isset($transactionData['payments'][0]['method_details']['card']['expiry_month'])) {
                
                // Access the keys if they exist
                $last4 = $transactionData['payments'][0]['method_details']['card']['last4'];
                $expiryYear = $transactionData['payments'][0]['method_details']['card']['expiry_year'];
                $expiryMonth = $transactionData['payments'][0]['method_details']['card']['expiry_month'];
                $expiryDate = Carbon::create($expiryYear, $expiryMonth, 1);
            } else {
                // Set everything to null if the keys don't exist
                $last4 = null;
                $expiryYear = null;
                $expiryMonth = null;
                $expiryDate = null;
            }
        } catch (\Exception $e) {
            // Handle any other exceptions here
            // Set everything to null in case of an exception
            $last4 = null;
            $expiryYear = null;
            $expiryMonth = null;
            $expiryDate = null;
        }

        // Extract the amount in cents and normalize it to dollars using $transactionData
        $amountAsString = $transactionData['details']['totals']['total'];
        $amountInDollars = number_format($amountAsString / 100, 2);


        // Extract plan name
        $plan = $transactionData['details']['line_items'][0]['product']['name'];
    
        Transaction::create([
            'user_id' => $user_id,
            'transaction_id' => $transactionData['id'],
            'subscription_id' => $subscription_id,
            'plan' => $plan,
            'amount' => $amountInDollars,
            'last4' => $last4,
            'expiry_date' => $expiryDate,
            'type' => $origin,
        ]);

        return response('Transcation handled', 200);
    }

    // Updates card information
    private function handlePaymentUpdate($transactionData, $origin){
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }

        $subscription_id = $transactionData['subscription_id'];

        try {
            // Check if the necessary keys exist before accessing them
            if (isset($transactionData['payments'][0]['method_details']['card']['last4']) &&
                isset($transactionData['payments'][0]['method_details']['card']['expiry_year']) &&
                isset($transactionData['payments'][0]['method_details']['card']['expiry_month'])) {
                
                // Access the keys if they exist
                $last4 = $transactionData['payments'][0]['method_details']['card']['last4'];
                $expiryYear = $transactionData['payments'][0]['method_details']['card']['expiry_year'];
                $expiryMonth = $transactionData['payments'][0]['method_details']['card']['expiry_month'];
                $expiryDate = Carbon::create($expiryYear, $expiryMonth, 1);
            } else {
                // Set everything to null if the keys don't exist
                $last4 = null;
                $expiryYear = null;
                $expiryMonth = null;
                $expiryDate = null;
            }
        } catch (\Exception $e) {
            // Handle any other exceptions here
            // Set everything to null in case of an exception
            $last4 = null;
            $expiryYear = null;
            $expiryMonth = null;
            $expiryDate = null;
        }

        // Extract the amount in cents and normalize it to dollars using $transactionData
        $amountAsString = $transactionData['details']['totals']['total'];
        

        if($amountAsString > 0){
            $amountInDollars = number_format($amountAsString / 100, 2);
        } else {
            $amountInDollars = 0;
        }

        // Extract plan name
        $plan = $transactionData['details']['line_items'][0]['product']['name'];

        Transaction::create([
            'user_id' => $user_id,
            'transaction_id' => $transactionData['id'],
            'subscription_id' => $subscription_id,
            'plan' => $plan,
            'amount' => $amountInDollars, // Default no payment required
            'last4' => $last4,
            'expiry_date' => $expiryDate,
            'type' => $origin,
        ]);

        return response('Transcation handled', 200);
        
    }

    private function handleSubscriptionActivated($transactionData){
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }

        // SAFETY CHECK - See if the user really is a lifetime member before awarding them a loyalty plan
        $price_id = $transactionData['items'][0]['price']['id'];

        if ($price_id === env('PADDLE_LOYALTY_PLAN')) {
            $user = User::where('id', $user_id)->first();
            if ($user && !$user->lifetime_member) {
                return response('User is not a lifetime member, he is attempting to get a discount without validation', 400);
            }
        }

        // Extract subscription ID
        $subscription_id = $transactionData['id'];
    
        // Convert the ISO 8601 timestamps to MySQL timestamp format using Carbon
        $startsAt = Carbon::parse($transactionData['current_billing_period']['starts_at']);
        $startsAtNormalized = $startsAt->toDateTimeString();
    
        $endsAt = Carbon::parse($transactionData['current_billing_period']['ends_at']);
        $subscriptionExpiryDate = $endsAt->toDateTimeString();

        // Extract IDs
        $customer_id = $transactionData['customer_id'];
        $address_id = $transactionData['address_id'];
        $business_id = $transactionData['business_id'];

        // Insert data into subscription table
        Subscription::create([
            'user_id' => $user_id,
            'starts_at' => $startsAtNormalized,
            'subscription_expiry_date' => $subscriptionExpiryDate,
            'subscription_id' => $subscription_id,
            'customer_id' => $customer_id,
            'business_id' => $business_id,
            'address_id' => $address_id,
        ]);

        // Save business information, if it exists
        if ($business_id) {
            $success = $this->saveBusinessDetails($user_id, $customer_id, $business_id);
        
            if (!$success) {
                return response('Failed to save business details', 400);
            }
        }

        // Save address information, if it exists
        if ($address_id) {
            $success = $this->saveAddressDetails($user_id, $customer_id, $address_id);
        
            if (!$success) {
                return response('Failed to save address details', 400);
            }
        }
    
        return response('Transcation handled', 200);
    }

    private function handleRefundCreated($transactionData){

        $subscription_id = $transactionData['subscription_id'];

        $subscription = Subscription::where('subscription_id', $subscription_id)->first();

        if (!$subscription) {
            return response('Subscription not found', 404);
        }

        // Extract user id
        $user_id = $subscription->user_id;

        // If it's a full refund set the subscription to refunded & create transaction record
        $fullRefund = $transactionData['data']['items'][0]['type'] === "full";

        if($fullRefund){

            // Check if the subscription is active
            $today = now()->toDateTimeString();

            // If subscription is active, cancel it from Paddle & disable auto-renew & set expiry date to yesterday
            if ($subscription->subscription_expiry_date >= $today) {
                $isSubscriptionCancelled = $this->cancelSubscriptionImmediately($subscription_id);

                if($isSubscriptionCancelled){
                    $subscription->auto_renew = false;
                }
                
                // Set the expiration date to be yesterday
                $subscription->subscription_expiry_date = Carbon::now()->subDay()->toDateTimeString();
            }

            // Set it to be refunded for our records
            $subscription->is_refunded = true;
            $subscription->save();

            // Create the transaction record
            $txn_id = $transactionData['transaction_id'];
            $amountAsString = $transactionData['data']['items'][0]['amount'];
            $amountInDollars = number_format($amountAsString / 100, 2);
           
            Transaction::create([
                'user_id' => $user_id,
                'transaction_id' => $txn_id,
                'subscription_id' => $subscription_id,
                'amount' => $amountInDollars,
                'type' => "refund",
            ]);

            return response('Transcation handled', 200);
        } 
        else{
            return response('Not a full refund', 200);
        }
    }

    private function handlePaymentPastDue($transactionData){
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }

        // Get the subscription ID
        $subscription_id = $transactionData['id'];

        // Cancel subscription immediately on Paddle
        $isSubscriptionCancelled = $this->cancelSubscriptionImmediately($subscription_id);

        if($isSubscriptionCancelled){
            // Set auto_renew off for the subscription
            $subscription = Subscription::where('subscription_id', $subscription_id)->latest()->first();
            $subscription->auto_renew = false;
            $subscription->save();

            return response('Transcation handled', 200);
        }

        return response('An error happened while cancelling the users subscription', 400);
    }

    // Handles auto-renew on/off
    private function handleSubscriptionUpdated($transactionData){
        $user_id = (int) $transactionData['custom_data']['uid'] ?? null;
    
        if (!$user_id) {
            // Handle cases where the user ID is not provided
            return response('User ID not provided in custom data', 400);
        }

        // If the subscription.update has a status of cancelled
        // All this means is that the subscription has been updated
        // on paddle to be cancelled. Don't do anything about it just ack it.
        $status = $transactionData['status'];
        if($status === 'canceled'){
            return response("User's subscription has been cancelled on paddle", 200);
        }

        // Otherwise update the user's auto-renew stuff   
        // Extract the subscription ID & scheduled_change
        $subscription_id = $transactionData['id'];
        $scheduledChange = $transactionData['scheduled_change'];
    
        $subscription = Subscription::where('subscription_id', $subscription_id)->latest()->first();
    
        if (!$subscription) {
            // Handle cases where the subscription is not found
            return response('Subscription not found', 404);
        }
    
        // Check if scheduled_change is null or not
        if (is_null($scheduledChange)) {
            // Auto-renew must be enabled if not already enabled
            if (!$subscription->auto_renew) {
                $subscription->update(['auto_renew' => true]);
                // You can add a log or send a notification for enabling auto-renew here
            }
        } else {
            // Auto-renew must be disabled if not already disabled
            if ($subscription->auto_renew) {
                $subscription->update(['auto_renew' => false]);
                // You can add a log or send a notification for disabling auto-renew here
            }
        }
    
        // You can add any additional logic or responses as needed
        return response('Auto-renew successfully toggled', 200);
    }
    

    
    public function handleWebhook(Request $request)
    {
        // if (!$request->hasHeader('Paddle-Signature')) {
        //     // Paddle-Signature header is missing, abort with a 403 status code
        //     abort(403);
        // }
    
        // // Verify Paddle signature
        // if (!$this->verifySignature($request)) {
        //     abort(403);
        // }
       
        $jsonData = $request->getContent();
        $data = json_decode($jsonData, true);
    
        // Extract origin
        $origin = $data['data']['origin'] ?? null;

        // Extract the event_type
        $eventType = $data['event_type'] ?? null;
    
        if (!$eventType) {
            // Handle cases where event_type is not set
            return response('Event type not provided in webhook data', 400);
        }
    
        // One-time charge, do nothing.
        // if($eventType === 'transaction.completed' && $origin === 'subscription_charge') {
        //     return response('Webhook Handled', 200);
        // }

        // Updating payment method
        if ($eventType === 'transaction.completed' && $origin === 'subscription_payment_method_change') {
            return $this->handlePaymentUpdate($data['data'], $origin);
        } 
        // A subscription was activated (initially)
        elseif($eventType === 'subscription.activated'){
            return $this->handleSubscriptionActivated($data['data']);
        }
        // Payment 
        elseif($eventType === 'transaction.completed' && $origin === 'web'){
            return $this->handleTransactionCompleted($data['data'], $origin);
        }
        // Recurring payment
        elseif($eventType === 'transaction.completed' && $origin === 'subscription_recurring'){
            return $this->handleRecurringSubscription($data['data'], $origin);
        }
        // Refund
        elseif ($eventType === 'adjustment.created') {
            return $this->handleRefundCreated($data['data']);
        }
        // Subscription past due
        elseif ($eventType === 'subscription.past_due'){
            return $this->handlePaymentPastDue($data['data']);
        }
        elseif ($eventType === 'subscription.updated'){
            return $this->handleSubscriptionUpdated($data['data']);
        }
        else {
            return false;
        }

        return response('Webhook Handled', 200);
    }

    // Reinstate subscription
    // https://developer.paddle.com/build/subscriptions/cancel-subscriptions
    public function reinstateSubscription(Request $request, $subscription_id){
        
        // SAFETY CHECK - Ensure the subscription ID is owned by user
        $user_id = auth()->user()->id;
        $latestSubscription = $this->getLatestSubscription($user_id);
        
        if (!$latestSubscription || $subscription_id !== $latestSubscription->subscription_id) {
            abort(403);
        }

        // SAFETY CHECK - Ensure the subscription hasn't expired yet
        $currentDate = now()->toDateTimeString();
        if ($latestSubscription->subscription_expiry_date < $currentDate) {
            abort(403, 'Subscription has already expired');
        }
    
        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/subscriptions/{$subscription_id}";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];
    
        // Define the body
        $body = [
            'scheduled_change' => null,
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->patch($apiUrl, $body);
    
        // Check if the request was successful
        if ($response->successful()) {
            return response()->json(['message' => 'Auto-renew has been enabled'], 200);
        } else {
            return response()->json(['message' => 'An unknown error has occurred. Please contact support.'], 500);
        }
    }
    
    ////////////////////////////////////////////////////////////////////////////////////////////////////////
    ////////////////////////////////////////// API Call Functions //////////////////////////////////////////
    ////////////////////////////////////////////////////////////////////////////////////////////////////////

    // Helper function to cancel subscription immediately
    private function cancelSubscriptionImmediately($subscription_id){

        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/subscriptions/{$subscription_id}/cancel";

        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];

        // Define the body
        $body = [
            'effective_from' => 'immediately',
        ];
    
        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->post($apiUrl, $body);

        // Check if the request was successful
        if ($response->successful()) {
            return true;
    
        } else {
            return false;
        }

    }
    // Cancels subscription
    // https://developer.paddle.com/build/subscriptions/cancel-subscriptions
    public function cancelSubscription(Request $request, $subscription_id)
    {
        // SAFETY CHECK - Ensure the subscription ID is owned by user
        $user_id = auth()->user()->id;
        $latestSubscription = $this->getLatestSubscription($user_id);
        
        if (!$latestSubscription || $subscription_id !== $latestSubscription->subscription_id) {
            abort(403);
        }

        // SAFETY CHECK - Ensure the subscription hasn't expired yet
        $currentDate = now()->toDateTimeString();
        if ($latestSubscription->subscription_expiry_date < $currentDate) {
            abort(403, 'Subscription has already expired');
        }
    
        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/subscriptions/{$subscription_id}/cancel";
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];
    
        // Define the body
        $body = [
            'effective_from' => 'next_billing_period',
        ];
    
        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->post($apiUrl, $body);

        // Check if the request was successful
        if ($response->successful()) {
            return response()->json(['message' => 'Auto-renew has been disabled'], 200);
        } else {
            return response()->json(['message' => 'An unknown error has occurred. Please contact support.'], 500);
        }
    
    }

    public function updatePaymentDetails(Request $request, $subscription_id){
        // SAFETY CHECK - Ensure the subscription ID is owned by user
        $user_id = auth()->user()->id;
        $latestSubscription = $this->getLatestSubscription($user_id);
        
        if (!$latestSubscription || $subscription_id !== $latestSubscription->subscription_id) {
            abort(403);
        }
    
        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/subscriptions/{$subscription_id}/update-payment-method-transaction";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->get($apiUrl);

        // Check if the request was successful
        if ($response->successful()) {
            // Process the response data as needed
            $responseData = $response->json();

            // Return the transaction ID as JSON
            return response()->json(['transactionId' => $responseData['data']['id']]);
        } else {
            // Handle the error case, e.g., log the error or return an error response
            return response('Failed to make API request', 500);
        }

    }


    public function generateInvoice(Request $request, $transaction_id){
    
        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/transactions/{$transaction_id}/invoice";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
        ];
    
    
        // Make the API request
        $response = Http::withHeaders($headers)->get($apiUrl);
    
        // Check if the request was successful
        if ($response->successful()) {

            $data = $response->json('data');
            $url = $data['url'];
        
            return redirect($url);

            //return redirect('/billing')->with('successMessage', 'Auto-renew has been disabled.');
    
        } else {
            return redirect('/billing')->with('errorMessage', 'An unknown error has occurred. Please contact support.');
        }

    }

    // Helper function for handleSubscriptionActivated
    // https://developer.paddle.com/api-reference/businesses/get-business
    private function saveBusinessDetails($user_id, $customer_id, $business_id){

        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/customers/{$customer_id}/businesses/{$business_id}";

        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->get($apiUrl);

        // Check if the request was successful
        if ($response->successful()) {
            $responseData = $response->json('data');

            // Extract the details
            $companyName = $responseData['name'];
            $companyNumber = $responseData['company_number'];
            $taxId = $responseData['tax_identifier'];

            // Update or create a record in the business_information table
            BusinessInformation::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'company_name' => $companyName,
                    'company_number' => $companyNumber,
                    'vat' => $taxId
                ]
            );

            return true;
        }

        return false;
    }

    // Helper function for handleSubscriptionActivated
    private function saveAddressDetails($user_id, $customer_id, $address_id){
        
        // Define the API URL
        $apiUrl = $this->baseEndpoint . "/customers/{$customer_id}/addresses/{$address_id}";

        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->get($apiUrl);

        // Check if the request was successful
        if ($response->successful()) {
            $responseData = $response->json('data');

            // Extract the details
            $first_line = $responseData['first_line'];
            $city = $responseData['city'];
            $postal_code = $responseData['postal_code'];
            $region = $responseData['region'];
            $country_code = $responseData['country_code'];

            // Update or create a record in the business_information table
            BusinessInformation::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'street' => $first_line,
                    'city' => $city,
                    'postal_code' => $postal_code,
                    'region' => $region,
                    'country' => $country_code
                ]
            );

            return true;
        }

        return false;
    }

    // https://developer.paddle.com/api-reference/businesses/update-business
    // https://developer.paddle.com/api-reference/businesses/create-business
    // https://developer.paddle.com/api-reference/addresses/update-address
    public function updateInvoiceInformation(Request $request){
        $user_id = auth()->user()->id;

        $latestSubscription = $this->getLatestSubscription($user_id);

        if(!$latestSubscription){
            return redirect('/billing')->with('errorMessage', 'No subscription found.');
        }

        $customerId = $latestSubscription->customer_id;
        $businessId = $latestSubscription->business_id;
        
        // Retrieve data from the request
        $contactEmail = auth()->user()->email;
        $company_name = $request->input('business-name');
        $company_number = $request->input('business-number');
        $taxId = $request->input('business-tax-id');

        if(empty($company_name)){
            
            return redirect('/billing')->with('errorMessage', 'Business name cannot be empty.');
        
        }

        // If a business ID exists, just update it
        if($businessId){
            
            $success = $this->updateBusiness(
                                $user_id, 
                                $customerId, 
                                $businessId, 
                                $company_name, 
                                $company_number, 
                                $taxId, 
                            );

            if(!$success){
                return redirect('/billing')->with('errorMessage', 'An unknown error has occurred updating the business. Please contact support.');
            }

        } 
        // If business ID doesn't exist, create one
        else {  

            $success = $this->createBusiness(
                            $user_id,
                            $customerId,
                            $businessId,
                            $company_name,
                            $company_number, 
                            $taxId, 
                            $latestSubscription
                        );

            if(!$success){
                return redirect('/billing')->with('errorMessage', 'An error has occurred creating the business. Please contact support.');
            }
           
        }

        return redirect('/billing')->with('successMessage', 'Successfully updated business information.');
    }

    // Helper function for updateInvoiceInformation
    private function createBusiness(
        $user_id,
        $customerId,
        $businessId,
        $company_name,
        $company_number, 
        $taxId, 
        $latestSubscription
        ){
        
        // https://api.paddle.com/customers/{customer_id}/businesses
        $apiUrl = $this->baseEndpoint . "/customers/{$customerId}/businesses";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];
    
    
        $body = [
            'name' => $company_name,
            'company_number' => $company_number,
            'tax_identifier' => $taxId,
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->post($apiUrl, $body);
        
        if ($response->successful()) {
            $responseData = $response->json();
            $bizId = $responseData['data']['id'];

            // Insert the new business ID
            $latestSubscription->update([
                'business_id' => $bizId,
            ]);

            BusinessInformation::updateOrCreate(
                ['user_id' => $user_id],
                [
                    'company_name' => $company_name,
                    'company_number' => $company_number,
                    'vat' => $taxId
                ]
            );

            return true;
    
        }

        return false;

    }

    // Helper function for updateInvoiceInformation
    private function updateBusiness(
        $user_id,
        $customerId, 
        $businessId, 
        $company_name, 
        $company_number, 
        $taxId, 
        ){

        // https://api.paddle.com/customers/{customer_id}/businesses/{business_id}
        $apiUrl = $this->baseEndpoint . "/customers/{$customerId}/businesses/{$businessId}";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];
    
        $body = [
            'name' => $company_name,
            'company_number' => $company_number,
            'tax_identifier' => $taxId,
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->patch($apiUrl, $body);
        
        // Check if the request was successful
        if ($response->successful()) {

            BusinessInformation::where('user_id', $user_id)->update([
                'company_name' => $company_name,
                'company_number' => $company_number,
                'vat' => $taxId,
            ]);
    
            return true;
    
        }

        return false;
    }

    // Helper function for updateInvoiceInformation
    public function updateAddress(Request $request){
        $user_id = auth()->user()->id;

        $latestSubscription = $this->getLatestSubscription($user_id);

        if(!$latestSubscription){
            return redirect('/billing')->with('errorMessage', 'No subscription found.');
        }

        // Extract IDs
        $customerId = $latestSubscription->customer_id;
        $addressId = $latestSubscription->address_id;


        $postal_code = $request->input('business-postal-code');
        $street = $request->input('business-street');
        $region = $request->input('business-region');
        $city = $request->input('business-city');
        $country = $request->input('business-country');

        if(empty($country)){
            return redirect('/billing')->with('errorMessage', 'Country cannot be empty.');
        }

        // https://api.paddle.com/customers/{customer_id}/addresses/{address_id}
        $apiUrl = $this->baseEndpoint . "/customers/{$customerId}/addresses/{$addressId}";
    
        // Define the headers
        $headers = [
            'Authorization' => 'Bearer ' . $this->apiKey,
            'Paddle-Version' => '1',
            'Content-Type' => 'application/json'
        ];
    
        $body = [
            'first_line' => $street,
            'city' => $city,
            'region' => $region,
            'country_code' => $country,
            'postal_code' => $postal_code
        ];

        // Make the API request
        $response = Http::withHeaders($headers)->asJson()->patch($apiUrl, $body);
        
        // Check if the request was successful
        if ($response->successful()) {

            BusinessInformation::where('user_id', $user_id)->update([
                'street' => $street,
                'city' => $city,
                'region' => $region,
                'country' => $country,
                'postal_code' => $postal_code,
            ]);
    
            return redirect('/billing')->with('successMessage', 'Successfully updated address information.');
    
        }

        return redirect('/billing')->with('errorMessage', 'An error has occurred while updating the address. Please contact support.');
    }
}