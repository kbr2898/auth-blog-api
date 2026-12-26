<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        return Post::all();
    }

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'content' => 'required|string',
    ]);

    $post = $request->user()->posts()->create([
        'title' => $request->title,
        'content' => $request->content,
    ]);

    return response()->json($post, 201);
}


    public function show(Post $post)
    {
        return $post;
    }

    public function update(Request $request, Post $post)
    {
        abort_if($post->user_id !== $request->user()->id, 403, 'Forbidden.');

        $data = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
        ]);

        $post->update($data);
        return $post;
    }

    public function destroy(Request $request, Post $post)
    {
        abort_if($post->user_id !== $request->user()->id, 403, 'Forbidden.');

        $post->delete();
        return response()->json(['message' => 'Post deleted']);
    }
}
