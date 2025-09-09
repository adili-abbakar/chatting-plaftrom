<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Password;


class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm() : View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request) : RedirectResponse
    {
        $request->validate(['email' => ['email', 'required']]);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT 
            ? back()->with(['status' => __($status)]) 
            : back()->withErrors(['email' => __($status)]);
    }
}
