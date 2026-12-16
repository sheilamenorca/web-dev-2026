<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $blogs = Blog::with(['user', 'category']);

        if ($request->q) {
            $blogs = $blogs->where('title', 'LIKE', "%$request->q%");
        }

        if ($request->user_id) {
            $blogs = $blogs->where('user_id', $request->user_id);
        }

        if ($request->category_id) {
            $blogs = $blogs->where('category_id', $request->category_id);
        }

        if ($request->tag_id) {
            $blogs->whereHas('tags', function ($query) use ($request) {
            $query->where('tags.id', $request->tag_id);
            });
        }

        $blogs = $blogs->latest()->paginate(9)->withQueryString();

        $users = User::all();
        $categories = Category::all();

        return view('blogs.list', compact('blogs', 'users', 'categories'));
    }

    public function create()
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blogs.add', compact('users', 'categories', 'tags'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $blog = Blog::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $request->body,
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect()->route('blogs.index')->with('success', 'Blog published successfully.');
    }

    public function show(Blog $blog)
    {
        $blog->load(['user', 'category', 'tags', 'comments.user']);

        $users = User::all();

        return view('blogs.detail', compact('blog', 'users'));
    }

    public function storeComment(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string|max:1000',
        ]);

        $blog->comments()->create([
            'user_id' => $request->user_id,
            'body' => $request->body,
        ]);

        return redirect()->route('blogs.show', $blog->id)->with('success', 'Comment posted successfully.');
    }

    public function destroyComment(Blog $blog, Comment $comment)
    {
        $comment = $blog->comments()->findOrFail($comment->id);
        $comment->delete();

        return redirect()->route('blogs.show', $blog->id)->with('success', 'Comment deleted successfully.');
    }

    public function edit(Blog $blog)
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        $blog->load('tags');

        return view('blogs.add', compact('blog', 'users', 'categories', 'tags'));
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'body' => 'nullable|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
        ]);

        $blog->update([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $request->body,
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect()->route('blogs.show', $blog->id)->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()->route('blogs.index')->with('success', 'Blog moved to trash.');
    }
}