<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function users(Request $request)
    {
        $users = User::where('id', '!=', $request->user()->id)->paginate(15);

        return view('users.index', ['users' => $users]);
    }

    public function searchUser(Request $request)
    {
        $search = $request->input('search_query');


        $users =  User::query()->when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('bio', 'like', "%{$search}%");
        })->where('id', '!=', $request->user()->id)->get();


        return view('users.index', compact('users', 'search'));
    }
}
