<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\AuthServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Unique;
use Illuminate\View\View;

class SignUpController extends Controller
{
    // Register form
    public function signUp():View
    {
        return view('auth.signup');
    }

    // Store Registerd User
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'min:3', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:'.User::class],
            'password' => ['required', 'min:8', 'string'],
            'password_confirmation' => ['required', 'same:password'],

        ]);

        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        Auth::login($user);

        return redirect()->intended(route('home'))->with('Account Was Created Successfully');
    }
}
