<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    // Display deleted users and blogs
    public function index()
    {
        $users = User::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->get();

        $blogs = Blog::onlyTrashed()
            ->with('user')
            ->orderByDesc('deleted_at')
            ->get();

        return view('trash.list', compact('users', 'blogs'));
    }

    // Restore deleted user
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'User restored successfully.');
    }

    // Permanently delete user and their blogs
    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($user) {

            // Permanently delete all blogs owned by this user
            $blogs = $user->blogs()->withTrashed()->get();

            foreach ($blogs as $blog) {
                $blog->forceDelete();
            }

            // Permanently delete the user
            $user->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'User permanently deleted.');
    }

    // Restore deleted blog
    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog restored successfully.');
    }

    // Permanently delete blog
    public function forceDeleteBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog permanently deleted.');
    }
}