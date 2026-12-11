@extends('common.main')

@section('content')

<h3 class="mb-4">Users</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('add') }}" method="POST" class="mb-4">
    @csrf

    <div class="row align-items-end">
        <div class="col-md-5 mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control"
                placeholder="Enter name" required>
        </div>

        <div class="col-md-5 mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                placeholder="Enter email" required>
        </div>

        <div class="col-md-2 mb-3">
            <button type="submit" class="btn btn-dark w-100">
                Save user
            </button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Blogs</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge bg-primary-subtle text-primary rounded-pill">
                            {{ $user->blogs_count }}
                            {{ $user->blogs_count == 1 ? 'post' : 'posts' }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        No users found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection