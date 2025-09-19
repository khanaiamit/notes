<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class RegisterController extends Controller
{
    public function register()
    {
        return view('register');
    }
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|min:6',
        ], [
            'email.unique' => 'This email ID is already taken. Please try another one.', 
        ]);

        $register = new User;
        $register->name = $request->name;
        $register->email = $request->email;
        $register->password = Hash::make($request->password);
        $register->password_hint = $request->password;
        $register->save();

        Mail::send('mail.register', [
            'name'   => $request->name,
            'email'        => $request->email,
            'password_hint' => $register->password_hint,
            'messagess'    => $request->message
        ], function ($message) use ($request) {
            $message->subject('USER REGISTER');
            $message->to($request->email);
        });

        return redirect()->route('user-login')->with('flash_success', 'Thank you for registering, please login.');
    }

    public function forget_password()
    {
        return view('forget-password');
    }
    public function forgetpasswordSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|exists:users'
        ]);
        $email = $request->email;
        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email' => $email,
            'token' => $token,
            'created_at' => Carbon::now()
        ]);
        $reset_link = url('/reset_password' . '?email=' . $email . '&token=' . $token);
        try {
            Mail::send('mail', ['reset_link' => $reset_link], function ($message) use ($email) {
                $message->to($email);
                $message->subject('Reset Password');
            });
            return back()->with('flash_success', 'Reset Link has been send on ' . $request->email);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    public function updatePasswordPage()
    {
        return view('reset');
    }

    public function updatePasswordSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|confirmed'
        ]);
        $email = $request->email;
        $password = $request->password;
        $token = $request->token;

        $tokenCheck = DB::table('password_reset_tokens')->where([
            'email' => $email,
            'token' => $token
        ])->first();

        if (!$tokenCheck) {
            return back()->withInput()->with('flash_error', 'Reset link has expired.');
        }
        User::where('email', $email)->update([
            'password' => Hash::make($password),
            'password_hint' => $request->password,
        ]);
        DB::table('password_reset_tokens')->where([
            'email' => $email,
        ])->delete();
        return redirect()->route('user-login')->with('flash_success', '
         updated, please Login');
    }
    function getRandomStringShuffle($length)
    {
        $stringSpace = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $stringLength = strlen($stringSpace);
        $string = str_repeat($stringSpace, ceil($length / $stringLength));
        $shuffledString = str_shuffle($string);
        $randomString = substr($shuffledString, 1, $length);
        return $randomString;
    }
}
