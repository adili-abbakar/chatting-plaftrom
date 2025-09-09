<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

use function PHPUnit\Framework\returnSelf;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::where(['user_id' => $request->user()->id])->orderBy("updated_at", 'DESC')->latest()->limit(20)->get();

        return view('post.post', ['posts' => $posts]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(['content' => ['required']]);

        $validated['user_id'] = $request->user()->id;
        Post::create($validated);

        return redirect()->route('post.index')->with('status', 'Post Created Successfully');
    }

    public function update(Request $request, Post $post) : RedirectResponse
    {
        $validated = $request->validate(['content' => 'required']);
        $post->update($validated);
        return redirect()->route('post.index')->with('status', 'Post Updated Successfully');
    }

    public function delete(Request $request, Post  $post): RedirectResponse
    {
        $post->delete();
        return redirect()->route('post.index')->with('status', 'Post Deleted Successfully');
    }
}
