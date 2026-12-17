<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Make sure this is imported
use Illuminate\Support\Facades\Hash;
use App\Models\User;

//use App\Mail\ResetPasswordMail;
use App\Mail\ForgotPasswordMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login()
    {
        // Check if the user is already authenticated
        if (Auth::check()) {
            if (Auth::user()->user_type == 1) {
                return redirect('admin/dashboard');
            } else if (Auth::user()->user_type == 2) {
                return redirect('teacher/dashboard');
            } else if (Auth::user()->user_type == 3) {
                return redirect('student/dashboard');
            } else if (Auth::user()->user_type == 4) {
                return redirect('parent/dashboard');
            } else if (Auth::user()->user_type == 5) {
                return redirect('principal/dashboard');
            }
        }

        // Otherwise, return the login view
        return view('auth.login');
    }

    public function AuthLogin(Request $request)
    {
        // Determine if the "remember me" checkbox was checked
        $remember = !empty($request->remember) ? true : false;

        // Attempt to authenticate the user
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
            // If authentication is successful, redirect to dashboard
            if (Auth::user()->user_type == 1) {
                return redirect('admin/dashboard');
            } else if (Auth::user()->user_type == 2) {
                return redirect('teacher/dashboard');
            } else if (Auth::user()->user_type == 3) {
                return redirect('student/dashboard');
            } else if (Auth::user()->user_type == 4) {
                return redirect('parent/dashboard');
            } else if (Auth::user()->user_type == 5) {
                return redirect('principal/dashboard');
            }
        } else {
            // If authentication fails, redirect back with an error message
            return redirect()->back()->with('error', 'Please enter correct email and password');
        }
    }

    public function forgotpassword()
    {
        // Otherwise, return the login view
        return view('auth.forgot');
    }

    public function PostForgotPassword(Request $request)
    {

        $user = User::getEmailSingle($request->email);
        if (!empty($user)) {
            $user->remember_token = Str::random(30);
            $user->save();
            Mail::to($user->email)->send(new  ForgotPasswordMail($user));
            return redirect()->back()->with('success', "Please check your email and reset your password");
        } else {
            return redirect()->back()->with('error', "Email not found in the system.");
        }
    }

    public function reset($remember_token)
    {
        $user = User::getTokenSingle($remember_token);

        if (!empty($user)) {
            $data['user'] = $user;
            return view('auth.reset', $data);
        } else {
            abort(404); // Abort with a 404 error if user is found
        }
    }

    public function PostReset($token, Request $request)
    {
        if ($request->password == $request->cpassword) {
            $user = User::getTokenSingle($token);
            $user->password = Hash::make($request->password);
            $user->remember_token = Str::random(30);
            $user->save();

            return redirect(url(''))->with('success', "Password successfully reset");
        } else {
            return redirect()->back()->with('error', "Password and confirm password does not match");
        }
    }





    public function logout()
    {
        Auth::logout();
        return redirect(url(''));
    }
}
