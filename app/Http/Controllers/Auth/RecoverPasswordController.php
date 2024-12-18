<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class RecoverPasswordController extends Controller
{
    public function view()
    {
        return view('auth.recoverpassword');
    }

}
