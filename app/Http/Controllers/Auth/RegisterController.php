<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Auth\Events\Registered; // To allow the registered() function to work
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Scyllaly\Hcaptcha\Facades\HCaptcha;
use App\Models\User;
use App\Models\Subscription;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    //protected $redirectTo = RouteServiceProvider::PAYMENT . '?bob=1';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    protected function registered(Request $request, $user){

        // Extract the plan name from the hidden input
        //$plan = $request->input('plan');

        // Redirect to payment page and pass the plan parameter
        return redirect('/pricing');
    
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {

        return Validator::make($data, [
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required', 
                'string', 
                'min:8', 
                'confirmed',
                'regex:/[a-z]/', // At least one lowercase letter
                'regex:/[A-Z]/', // At least one uppercase letter
                'regex:/[0-9]/', // At least one digit
            ],
            'terms' => ['accepted'],
            'h-captcha-response' => 'required|HCaptcha'
        ],
        [
            'h-captcha-response.required' => 'Please verify that you are not a robot.',
            'h-captcha-response.h_captcha' => 'Captcha error! Try again later or contact site admin.',
            // Add custom error messages for password requirements
            'password.regex' => 'The password must include at least one uppercase and lowercase letter and one number.'
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {

        $user = User::create([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'terms_accepted' => true,
            'ip_address' => \Request::ip(),
        ]);

        // Subscription::create([
        //     'user_id' => $user->id,
        // ]);

        return $user;
    }

    protected function showRegistrationForm()
    {
        return response()
            ->view('auth.register')
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate');
    }
}
