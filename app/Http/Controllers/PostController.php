<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->paginate(10);
        return response()->json([
            'success' => true,
            'data' => $posts
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required|string',
            'content' => 'nullable|string'
        ]);

        $post = Post::create($validated);

        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    public function show($id)
    {
        $post = Post::with('user')->findOrFail($id);
        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $validated = $request->validate([
            'title' => 'sometimes|string',
            'content' => 'nullable|string'
        ]);
        $post->update($validated);

        return response()->json([
            'success' => true,
            'data' => $post
        ]);
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return response()->json([
            'success' => true,
            'data' => null
        ]);
    }
}

