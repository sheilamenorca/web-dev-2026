<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Status;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('status')->withCount('blogs');

        if ($request->filled('q')) {
            $q = $request->q;

            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'LIKE', "%{$q}%")
                    ->orWhere('email', 'LIKE', "%{$q}%");
        });
}

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        $users = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $statuses = Status::orderBy('name')->get();

        return view('users.list', compact('users', 'statuses'));
    }

    public function create()
    {
        $statuses = Status::orderBy('name')->get();

        return view('users.add', compact('statuses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'status_id' => 'nullable|exists:statuses,id',
        ]);

        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User saved successfully.');
    }

    public function edit(User $user)
    {
        $statuses = Status::orderBy('name')->get();

        return view('users.add', compact('user', 'statuses'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'status_id' => 'nullable|exists:statuses,id',
        ]);

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User moved to trash.');
    }
}