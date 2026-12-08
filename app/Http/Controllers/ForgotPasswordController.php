<?php

namespace App\Http\Controllers;

class ForgotPasswordController extends Controller
{
    public function showRequest()
    {
        return view('auth.forgot-password');
    }
}
