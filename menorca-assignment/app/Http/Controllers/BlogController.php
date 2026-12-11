<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BlogController extends Controller
{
    public function addBlog(Request $request) {

        DB::table('blogs')->insert([
            'user_id' => $request->input('user_id'),
            'title' => $request->input('title'),
            'description' => $request->input('description'),
            'body' => $request->input('body')
        ]);

        return redirect()->route('blogs.list')->with('success', 'Blog published');
    }

    public function getAllBlogs() {
        $blogs = Blog::with('user')->get();

        return view('blogs.index', compact('blogs'));
    }

    public function index()
    {
        $users = DB::table('users')->get();

        return view('blogs.create', compact('users'));
    }
}
