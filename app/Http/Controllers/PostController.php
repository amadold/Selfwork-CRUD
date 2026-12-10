<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index', 'show'])
        ];
    }

    public function create()
    {
        return view('posts.create');
    }

    public function stored(PostRequest $request)
    {

        Post::create([
            'title' => $request->title,
            'author' => $request->author,
            'content' => $request->content,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : 'media/mountain.jpg',
            'user_id' => Auth::user()->id
        ]);

        return redirect(route('confirmation'));
    }

    public function confirmation()
    {
        return view('posts.confirmation');
    }

    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function show(post $post)
    {
        return view('posts.detail', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $post->update([
            'title' => $request->title,
            'author' => $request->author,
            'content' => $request->content,
            'img' => $request->file('img') ? $request->file('img')->store('images', 'public') : 'media/mountain.jpg'
        ]);

        return redirect(route('index', compact('post')));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        $post->delete();
        return redirect(route('index'));
    }
}
