<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;


use function Laravel\Prompts\password;

class ResetPasswordController extends Controller
{
    public function showResetForm(Request $request, $token) : View
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->email]);
    }

    public function reset(Request $request) : RedirectResponse
    {
        $validate = $request->validate([
            'token' => ['required'],
            'password' => ['required', 'min:8', 'string'],
            'password_confirmation' => ['required', 'same:password'],
        ]);


        $status = Password::reset(
            $request->only('email', 'password_confirmation', 'password', 'token'),
            function ($user, $password){
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remeber_token' => Str::random(60)
                ]);

            }
        );

        return $status === Password::PasswordReset
            ? redirect()->route('login')->with(['status' =>  __($status)]) 
            : back()->withErrors(['email' => [__($status)]]);
    }
}
