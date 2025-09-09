<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

use function Pest\Laravel\get;

class HomeController extends Controller
{
    public function home():View
    {
        $posts = Post::limit(30)->latest()->get();


        return view('home.index', ['posts' => $posts]);
    }
}
