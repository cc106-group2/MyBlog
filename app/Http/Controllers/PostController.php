<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'category' => 'required',
        ]);

        Post::create([
            'title' => $request->title,
            'body' => $request->body,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post created!');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }

    public function edit(Post $post)
    {
        //if ($post->user_id !== Auth::id()) {
          //  abort(403, 'Hindi mo post ito!');
        //}
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
       // if ($post->user_id !== Auth::id()) {
        //    abort(403, 'Hindi mo post ito!');
        //}

        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post->update($request->only('title', 'body'));

        return redirect()->route('posts.index')->with('success', 'Post updated!');
    }

    public function destroy(Post $post)
    {
       // if ($post->user_id !== Auth::id()) {
         //   abort(403, 'Hindi mo post ito!');
        //}

        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted!');
    }
}
