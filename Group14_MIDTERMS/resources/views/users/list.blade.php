@extends('common.main')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Users</h3>

        <a href="{{ route('users.create') }}" class="btn btn-dark">
            <i class="bi bi-plus-lg me-1"></i> Add user
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('users.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-lg-5">
                        <label class="form-label">Search</label>
                        <input type="text" name="q" class="form-control" placeholder="Search name or email" value="{{ request('q') }}">
                    </div>

                    <div class="col-12 col-sm-6 col-lg-4">
                        <label class="form-label">Status</label>
                        <select name="status_id" class="form-select">
                            <option value="">All statuses</option>

                            @foreach($statuses as $status)
                                <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                    {{ $status->display_name }} {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-3 d-flex gap-2">
                        <button type="submit" class="btn btn-dark flex-fill">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary flex-fill"> Reset </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Name</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Blogs</th>
                        <th class="text-end pe-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="fw-semibold ps-3">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <x-status-badge :status="$user->status" />
                            </td>

                            <td>
                                {{ $user->blogs_count }} post
                            </td>

                            <td class="text-end text-nowrap pe-3">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-outline-primary me-1"> Edit </a>

                                <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $user->id }}">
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

        <div class="card-footer bg-white pt-3 pb-0">
            {{ $users->withQueryString()->links() }}
        </div>
    </div>

    @foreach($users as $user)
        <x-delete-modal
            id="deleteModal{{ $user->id }}"
            title="Delete user?"
            message="Are you sure you want to move {{ $user->name }} to Trash? This user can be restored later."
            :action="route('users.destroy', $user->id)"
        />
    @endforeach

@endsection