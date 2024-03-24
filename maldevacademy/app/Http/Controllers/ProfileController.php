<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Str;
use Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function viewProfile(Request $request){
        return view('profile');
    }

    // Update password
    public function changePassword(Request $request){
        $currentPassword = $request->password;
        $newPassword = $request->newPassword;
        $newPasswordConfirm = $request->newPasswordConfirm;

        if (!(Hash::check($currentPassword, Auth::user()->password))) {
            // Current password is incorrect
            return redirect()->back()->with(['errorMessage' => 'Incorrect password.']);
        }

        if (strlen($newPassword) < 8) {
            // New password does not meet minimum length requirement
            return redirect()->back()->with(['errorMessage' => 'Password must be at least 8 characters.']);
        }

        if (!preg_match('/[a-z]/', $newPassword)) {
            // New password does not have a lowercase letter
            return redirect()->back()->with(['errorMessage' => 'Password must include at least one lowercase letter.']);
        }

        if (!preg_match('/[A-Z]/', $newPassword)) {
            // New password does not have an uppercase letter
            return redirect()->back()->with(['errorMessage' => 'Password must include at least one uppercase letter.']);
        }

        if (!preg_match('/[0-9]/', $newPassword)) {
            // New password does not have a number
            return redirect()->back()->with(['errorMessage' => 'Password must include at least one number.']);
        }

        if(strcmp($newPassword, $newPasswordConfirm) !== 0){
            // New password and new password confirmation do not match
            return redirect()->back()->with(['errorMessage' => 'Passwords do not match']);
        }

        if(strcmp($currentPassword, $newPassword) === 0){
            // Current password and new password same
            return redirect()->back()->with(['errorMessage' => 'New password cannot be the same as your current password']);
        }

        // Change Password
        $user = Auth::user();
        $user->password = bcrypt($newPassword);
        $user->save();

        return redirect()->back()->with("successMessage","Password successfully changed");
    }
}
