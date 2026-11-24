<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function addUser(Request $request ) {
        DB::table('user')->insert([
            'last_name' => $request->input('last_name')
        ]);

        return redirect()->route('user.list');    }

    public function getAllUsers() {
        $users = DB::table('user')->get();
        return view('user.list', compact('users'));
    }

    public function index() {
        return view('user.add');
    }

}
