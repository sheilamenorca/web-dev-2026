@extends('common.main')

@section('content')

    <div class="mb-4">
        <h3 class="mb-0">Trash</h3>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-4">

        <h5 class="mb-3">Users</h5>

        <div class="card">
            <div class="card-body">

                @forelse($users as $user)

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $user->name }}</strong>

                            <div class="small text-muted">
                                Deleted {{ $user->deleted_at->diffForHumans() }}
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <form action="{{ route('trash.users.restore', $user->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-sm btn-outline-success"> Restore </button>
                            </form>

                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteUserModal{{ $user->id }}"> Delete forever </button>
                        </div>

                    </div>

                @empty
                    <p class="text-muted text-center mb-0 py-3"> No deleted users. </p>
                @endforelse
            </div>
        </div>

    </div>

    <div class="mb-4">

        <h5 class="mb-3">Blogs</h5>

        <div class="card">
            <div class="card-body">

                @forelse($blogs as $blog)

                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <strong>{{ $blog->title }}</strong>

                            <div class="small text-muted">
                                by {{ $blog->user->name ?? 'Unknown author' }}
                                · Deleted {{ $blog->deleted_at->diffForHumans() }}
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <form action="{{ route('trash.blogs.restore', $blog->id) }}" method="POST">
                                @csrf
                                @method('PATCH')

                                <button type="submit" class="btn btn-sm btn-outline-success"> Restore </button>
                            </form>

                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteBlogModal{{ $blog->id }}">
                                Delete forever
                            </button>
                        </div>
                    </div>

                @empty
                    <p class="text-muted text-center mb-0 py-3"> No deleted blogs. </p>

                @endforelse
            </div>
        </div>
    </div>


    @foreach($users as $user)
        <x-delete-modal
            id="deleteUserModal{{ $user->id }}"
            title="Delete forever?"
            message="Are you sure you want to permanently delete {{ $user->name }}? Their blogs and comments will also be removed."
            :action="route('trash.users.delete', $user->id)"
            buttonText="Delete forever"
        />
    @endforeach

    @foreach($blogs as $blog)
        <x-delete-modal
            id="deleteBlogModal{{ $blog->id }}"
            title="Delete forever?"
            message='Are you sure you want to permanently delete "{{ $blog->title }}"? This action cannot be undone.'
            :action="route('trash.blogs.delete', $blog->id)"
            buttonText="Delete forever"
        />
    @endforeach

@endsection