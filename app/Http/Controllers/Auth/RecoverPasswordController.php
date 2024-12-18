<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\MailModel;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RecoverPasswordController extends Controller
{
    public function view()
    {
        return view('auth.recoverpassword');
    }

    public function send(Request $request) {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $token = Password::broker()->createToken($user);
            $resetLink = url(route('recoverpassword.showresetform', ['token' => $token, 'email' => $request->email], false));

            $mailData = [
                'email' => $request->email,
                'resetLink' => $resetLink,
            ];

            Mail::send('emails.recovermail', ['mailData' => $mailData], function ($message) use ($request) {
                $message->to($request->email);
                $message->subject('Password Reset Request');
            });

            return back()->with('status', 'We have emailed your password reset link!');
        }

        return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
    }

    public function showResetForm(Request $request, $token = null) {
        return view('auth.passwordreset')->with(['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|confirmed|min:8',
        ]);
    
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );
    
        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password reset successfully.');
        }
    
        return back()->withErrors(['email' => __($status)]);
    }
    

}
