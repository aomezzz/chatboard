<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        // Eager load relationships to avoid N+1 problem
        $posts = Post::with(['user', 'tags'])->latest()->get();
        return view('dashboard', ['posts' => $posts]);
    }

    public function show(Post $post)
    {
        // Eager load comments and their users
        $post->load('comments.user', 'user', 'tags');
        return view('posts.show', ['post' => $post]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => 'required|string|max:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'tags' => 'nullable|string', // Comma-separated tags
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            // Store image in 'public/posts' directory
            $path = $request->file('image')->store('posts', 'public');
        }

        $post = Post::create([
            'user_id' => auth()->id(),
            'body' => $validated['body'],
            'image' => $path,
        ]);

        // Handle tags
        if (!empty($validated['tags'])) {
            $tagNames = explode(',', $validated['tags']);
            $tagIds = [];
            foreach($tagNames as $tagName) {
                $tagName = trim($tagName);
                if ($tagName) {
                    $tag = Tag::firstOrCreate(
                        ['slug' => Str::slug($tagName)],
                        ['name' => $tagName]
                    );
                    $tagIds[] = $tag->id;
                }
            }
            $post->tags()->sync($tagIds); // Attach tags to post
        }

        return redirect()->route('dashboard');
    }
}