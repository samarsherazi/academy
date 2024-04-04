<?php

namespace App\Http\Controllers\Mfa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
// use PragmaRX\Google2FA\Google2FA;
use PragmaRX\Google2FAQRCode\Google2FA;
// use PragmaRX\Google2FA\Support\Constants;

class SetupMfaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function setupMfaForm() {
        $user = auth()->user();
    
        // Redirect if the user has already set up 2FA
        if (!empty($user->google2fa_secret)) {
            return redirect('/');
        }
    
        $google2fa = new Google2FA();
        $google2fa->setAlgorithm(Constants::SHA512);
    
        if (!session()->has('google2fa_secret')) {
            session(['google2fa_secret' => $google2fa->generateSecretKey()]);
        }
    
        $sessionSecret = session('google2fa_secret');
        $inlineUrl = $google2fa->getQRCodeInline(
            'Your Company Name',
            $user->email,
            $sessionSecret
        );
    
        // Extract the code to display in the blade
        $sessionSecret = session('google2fa_secret');

        return view('auth.mfa.setupmfa', [
            'inlineUrl' => $inlineUrl,
            'secret' => $sessionSecret // Pass the secret key to the view
        ]);
    }
    

    public function verifyMfa(Request $request) {
        $google2fa = new Google2FA();
        $google2fa->setAlgorithm(Constants::SHA512);
    
        $user = auth()->user();

        // Check if 2FA is already verified
        if (!empty($user->google2fa_secret)) {
            return redirect('/'); // Redirect to the main page if already verified
        }

        $sessionSecret = session('google2fa_secret');
        $secret = $request->input('secret');
        $valid = $google2fa->verifyKey($sessionSecret, $secret);
    
        if ($valid) {
            $user->google2fa_secret = $sessionSecret; // Save to DB after successful verification
            $user->save();
            session()->forget('google2fa_secret');
            return redirect('/'); // Redirect to the main page
        } else {
            return back()->with('error', 'The code entered is invalid.');
        }
    }
}
