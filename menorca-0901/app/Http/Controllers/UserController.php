<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class UserController extends Controller {

    public function addUser(Request $request ) {
        DB::table('user')->insert([
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'username' => $request->input('username'),
            'city' => $request->input('city'),
            'zip' => $request->input('zip'),
            'status_id' => $request->input('status')

        ]);

        return redirect()->route('user.list');    
    }

    public function getAllUsers() {
        //$users = DB::table('user')->get();
        $users = User::with('status')->get();
        return view('user.list', compact('users'));
    }

    public function index() {
        $statuses = DB::table('statuses')->get();
        return view('user.add', compact('statuses'));
    }

}

