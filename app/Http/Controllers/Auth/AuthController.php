<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\ForgotPasswordMail;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;


class AuthController extends Controller
{

    public function showLoginForm()
{
    $stores = Store::all();
    return view('auth.login', compact('stores'));
}

public function login(Request $request)
{
    $request->validate([
        'email'    => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)
        ->where('status', 1)
        ->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return back()->withErrors(['email' => 'Invalid email or password']);
    }

    // 🔐 STORE USER CHECK
    if ($user->user_role !== 'admin') {

        if (!$request->store_id) {
            return back()->withErrors(['store_id' => 'Please select store']);
        }

        if ((int)$user->store_id !== (int)$request->store_id) {
            return back()->withErrors(['store_id' => 'Invalid store selected']);
        }
    }

    Auth::login($user);

    // ✅ SET STORE CONTEXT (CRITICAL FIX)
   Auth::login($user);

if ($user->user_role === 'admin') {
    session(['store_id' => Store::first()->id]);
} else {
    session(['store_id' => (int)$request->store_id]);
}



    return redirect()->route('dashboard');
}




    //  logout
   public function logout()
{
    // Flush all session data before logging out
    Session::flush();

    // Logout user
    Auth::logout();

    // Redirect to home with success message
    return redirect('/')->with('success', "Logout Successful!");
}



    // forgot password
    public function forgot_password(Request $request)
{
    $user = User::select('id', 'email')->where('email', $request->email)->first();

    if ($user) {
        $user->remember_token = Str::random(40);
        $user->save();

        Mail::to($user->email)->send(new ForgotPasswordMail($user));

        return redirect()->back()->with('success', "Password reset link sent to your mail.");
    }

    return redirect()->back()->with('error', "Email not found!");
}


    // Reset Password
        public function reset($token)
{
    $user = User::select('id')->where('remember_token', $token)->exists();

    if ($user) {
        return view('auth.reset');
    }

    abort(404);
}


    // Post Reset
    public function post_reset($token, Request $request)
    {
        $user = User::where('remember_token', '=', $token)->first();

        if (!empty($user)) {
            if ($request->password == $request->cpassword) {
                $user->password = Hash::make($request->password);

                if (empty($user->email_verified_at)) {
                    $user->email_verified_at = now();
                }

                $user->remember_token = Str::random(40);
                $user->save();

                return redirect('/')->with('success', "Password Successfully Reset");
            }
            else {
                return redirect()->back()->with('error', "Password and Confirm Password do not match.");
            }
        }
        else {
            return redirect()->back()->with('error', "Invalid or expired reset token.");
        }
    }

    public function profile(){
        return view('profile');
    }

}
