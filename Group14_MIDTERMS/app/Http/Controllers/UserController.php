<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Display users
    public function index(Request $request)
    {
        $query = User::with('status')
            ->withCount('blogs');

        // Search by name or email
        if ($request->filled('q')) {
            $search = strtolower($request->q);

            $query->where(function ($q) use ($search) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$search}%"])
                  ->orWhereRaw('LOWER(email) LIKE ?', ["%{$search}%"]);
            });
        }

        // Filter by status
        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        // Get users with pagination
        $users = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Get statuses for the filter dropdown
        $statuses = Status::orderBy('name')->get();

        return view('users.list', compact('users', 'statuses'));
    }

    // Show add user form
    public function create()
    {
        $statuses = Status::orderBy('name')->get();

        return view('users.add', compact('statuses'));
    }

    // Save new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ]);

        User::create($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User saved successfully.');
    }

    // Show edit user form
    public function edit(User $user)
    {
        $statuses = Status::orderBy('name')->get();

        return view('users.add', compact('user', 'statuses'));
    }

    // Update existing user
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'status_id' => ['nullable', 'exists:statuses,id'],
        ]);

        $user->update($validated);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    // Move user to Trash (Soft Delete)
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User moved to trash.');
    }
}