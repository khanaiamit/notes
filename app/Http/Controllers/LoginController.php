<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }
    public function loginStore(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $credentials['password'] = $request->password;
        if (Auth::attempt($credentials)) {
            return redirect()->route('index')->with('flash_success', 'Login Successful');
        } else {
            return back()->with('flash_error', 'Invalid Credentials');
        }
    }
    public function logOut()
    {
        Auth::logout();
        return redirect()->route('index')->with('message', 'Successfully Logged Out Please Login');
    }
}
