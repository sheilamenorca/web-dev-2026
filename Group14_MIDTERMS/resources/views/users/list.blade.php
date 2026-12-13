
@extends('common.main')

@section('title', 'Users')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Users</h3>

    <a href="{{ route('users.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i> Add user
    </a>
</div>

{{-- Success message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Search and Filter --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('users.index') }}" method="GET">
            <div class="row g-2 align-items-end">

                <div class="col-md-6">
                    <label class="form-label">Search</label>
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Search name or email"
                        value="{{ request('q') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status_id" class="form-select">
                        <option value="">All statuses</option>

                        @foreach($statuses as $status)
                            <option
                                value="{{ $status->id }}"
                                {{ request('status_id') == $status->id ? 'selected' : '' }}
                            >
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Users Table --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Blogs</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td class="fw-semibold">{{ $user->name }}</td>

                        <td>{{ $user->email }}</td>

                        {{-- Status --}}
                        <td>
                            @if($user->status)
                                <span class="badge {{ $user->status->name === 'Active' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $user->status->name }}
                                </span>
                            @else
                                <span class="badge text-bg-secondary">
                                    No status
                                </span>
                            @endif
                        </td>

                        {{-- Blog Count --}}
                        <td>
                            {{ $user->blogs_count }}
                            {{ $user->blogs_count == 1 ? 'post' : 'posts' }}
                        </td>

                        {{-- Actions --}}
                        <td>
                            <a
                                href="{{ route('users.edit', $user->id) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteModal"
                                data-delete-url="{{ route('users.destroy', $user->id) }}"
                                data-user-name="{{ $user->name }}"
                            >
                                Delete
                            </button>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No users found.
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    {{-- Pagination --}}
    <div class="card-footer bg-white d-flex justify-content-between align-items-center">
        <small class="text-muted">
            {{ $users->total() }} users
        </small>

        {{ $users->links() }}
    </div>
</div>


{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    Delete user?
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>
            </div>

            <div class="modal-body">
                <p id="deleteModalMessage" class="mb-0"></p>
            </div>

            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <form id="deleteForm" action="#" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </form>
            </div>

        </div>
    </div>
</div>

{{-- Modal Script --}}
<script>
    const deleteModal = document.getElementById('deleteModal');

    deleteModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const deleteUrl = button.getAttribute('data-delete-url');
        const userName = button.getAttribute('data-user-name');

        document.getElementById('deleteForm').action = deleteUrl;

        document.getElementById('deleteModalMessage').textContent =
            'Are you sure you want to move ' + userName + ' to Trash? This user can be restored later.';
    });
</script>

@endsection
