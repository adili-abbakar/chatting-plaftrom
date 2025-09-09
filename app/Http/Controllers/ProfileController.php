<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Show Profile page
    public function profile(Request $request)
    {
        $user = $request->user();

        return view('profile.profile', ['user' => $user]);
    }

    /**
     * Update profile.
     */
    public function updateProfile(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'min:3'],
            'bio' => ['required', 'min:3'],
            'email' => ['required', 'email', Rule::unique(User::class)->ignore($user)],
        ]);


        $user->update($data);
        $user->bio = $data['bio'];
        $user->save();
        return redirect()->route('profile')->with('status', 'Profile Updated Successfully');
    }

    /**
     * Update Profile Password
     */
    public function updatePassword(Request $request, User $user)
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'min:8', 'string', 'confirmed'],
            'password_confirmation' => ['required', 'same:password'],


        ]);
        $data['password'] = Hash::make($data['password']);
        $user->update(['password' => $data['password']]);
       return redirect()->route('profile')->with('status', 'Password Updated Successfully');
    }

     /**
     * Delete account view.
     */
    public function delete(Request $request, User $user)
    {   
        $user = $request->user();
        return view('profile.delete', ['user' => $user]);
    }


    /**
     * Remove account.
     */
    public function destroy(Request $request, User $user)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $user->delete();

        return redirect()->route('home')->with('status', 'Account Deleted Successfully');
    }
}