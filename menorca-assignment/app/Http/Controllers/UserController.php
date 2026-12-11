<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function addUser(Request $request) {
        DB::table('users')->insert([
            'name' => $request->input('name'),
            'email' => $request->input('email')
        ]);

        return redirect()->route('user.list')->with('success', 'User saved');
    }

    public function getAllUsers() {
        $users = User::withCount('blogs')->get();

        return view('users.index', compact('users'));
    }

    public function index() {
        return view('users.index');
    }
}
