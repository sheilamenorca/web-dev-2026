<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Tag;
use App\Models\Comment;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlogController extends Controller
{
    use SoftDeletes;
    // Display blogs
    public function index(Request $request)
    {
        $query = Blog::with(['user', 'category']);

        // Search by title
        if ($request->filled('q')) {
            $query->where('title', 'LIKE', '%' . $request->q . '%');
        }

        // Filter by author
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Get blogs with pagination
        $blogs = $query->latest()
            ->paginate(9)
            ->withQueryString();

        // Dropdown options
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();

        return view('blogs.list', compact(
            'blogs',
            'users',
            'categories'
        ));
    }


    // Show create blog form
    public function create()
    {
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return view('blogs.add', compact(
            'users',
            'categories',
            'tags'
        ));
    }

    // Save new blog
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        // Prepare blog data
        $blogData = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'body' => strip_tags(
                $validated['body'] ?? '',
                '<p><br><strong><b><em><i><u><s><ul><ol><li><h1><h2><h3><blockquote><a>'
            ),
        ];

        // Create blog
        $blog = Blog::create($blogData);

        // Save selected tags
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog published successfully.');
    }

    // Display a single blog
    public function show(Blog $blog)
    {
        $blog->load([
            'user',
            'category',
            'tags',
            'comments' => function ($query) {
                $query->with('user')->latest();
            }
        ]);

        $users = User::orderBy('name')->get();

        return view('blogs.detail', compact('blog', 'users'));
    }


    // Save a new comment
    public function storeComment(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $blog->comments()->create([
            'user_id' => $validated['user_id'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Comment posted successfully.');
    }

    // Delete a comment
    public function destroyComment(Blog $blog, Comment $comment)
    {
        // Make sure the comment belongs to this blog
        $blog->comments()
            ->where('id', $comment->id)
            ->firstOrFail()
            ->delete();

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Comment deleted successfully.');
    }


    // Show edit blog form
    public function edit(Blog $blog)
    {
        $users = User::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        $blog->load('tags');

        return view('blogs.add', compact(
            'blog',
            'users',
            'categories',
            'tags'
        ));
    }

    // Update existing blog
    public function update(Request $request, Blog $blog)
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $blogData = [
            'user_id' => $validated['user_id'],
            'category_id' => $validated['category_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'body' => strip_tags(
                $validated['body'] ?? '',
                '<p><br><strong><b><em><i><u><s><ul><ol><li><h1><h2><h3><blockquote><a>'
            ),
        ];

        $blog->update($blogData);

        // Replace old tags with selected tags
        $blog->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Blog updated successfully.');
    }

    // Move blog to Trash
    public function destroy(Blog $blog)
    {
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog moved to trash.');
    }



}
