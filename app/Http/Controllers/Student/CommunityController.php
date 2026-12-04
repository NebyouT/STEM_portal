<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'comments', 'cohort'])
            ->orderByDesc('pinned')
            ->latest()
            ->paginate(15);

        return view('student.community.index', compact('posts'));
    }

    public function show(Post $post)
    {
        $post->load(['user', 'comments.user', 'cohort']);

        return view('student.community.show', compact('post'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'body' => 'required|string',
            'category' => 'required|in:discussion,resource,showcase',
        ]);

        Post::create(array_merge($validated, [
            'user_id' => auth()->id(),
            'cohort_id' => auth()->user()->enrollments()->first()?->cohort_id,
        ]));

        return redirect()->route('student.community.index')
            ->with('success', 'Post created successfully!');
    }

    public function storeComment(Request $request, Post $post)
    {
        $validated = $request->validate([
            'body' => 'required|string',
        ]);

        Comment::create([
            'post_id' => $post->id,
            'user_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Comment added!');
    }
}
