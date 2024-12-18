<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\MailModel;
use Illuminate\Support\Facades\Mail;

class RecoverPasswordController extends Controller
{
    public function view()
    {
        return view('auth.recoverpassword');
    }

    function send(Request $request) {

        $mailData = [
            'email' => $request->email,
        ];

        Mail::to($request->email)->send(new MailModel($mailData));
        return redirect()->route('login');
    }

}
