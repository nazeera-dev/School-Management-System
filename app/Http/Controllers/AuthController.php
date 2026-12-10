<?php

 namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Make sure this is imported
use Hash;

class AuthController extends Controller
{
    public function login()
    {
        // Check if the user is already authenticated
        if (Auth::check()) {
            if (Auth::user()->user_type == 1) {
               return redirect('admin/dashboard');
            }
            else if (Auth::user()->user_type == 2) {
                return redirect('teacher/dashboard');
            }
            else if (Auth::user()->user_type == 3) {
                return redirect('student/dashboard');
            }
            else if (Auth::user()->user_type == 4) {
                return redirect('parent/dashboard');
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
            }
            else if (Auth::user()->user_type == 2) {
                return redirect('teacher/dashboard');
            }
            else if (Auth::user()->user_type == 3) {
                return redirect('student/dashboard');
            }
            else if (Auth::user()->user_type == 4) {
                return redirect('parent/dashboard');
            }

        } else {
            // If authentication fails, redirect back with an error message
            return redirect()->back()->with('error', 'Please enter correct email and password');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect(url(''));
    }

}



