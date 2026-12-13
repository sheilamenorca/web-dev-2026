
@extends('common.main')

@section('title', 'Trash')

@section('content')

{{-- Page Header --}}
<div class="mb-4">
    <h3 class="mb-0">Trash</h3>
</div>

{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Users Section --}}
<div class="mb-4">

    <h5 class="mb-3">Users</h5>

    <div class="card">
        <div class="card-body">

            @forelse($users as $user)

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                    {{-- User Information --}}
                    <div>
                        <strong>{{ $user->name }}</strong>

                        <div class="small text-muted">
                            Deleted {{ $user->deleted_at->diffForHumans() }}
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2">

                        <form
                            action="{{ route('trash.users.restore', $user->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-sm btn-outline-success">
                                Restore
                            </button>
                        </form>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#permanentDeleteModal"
                            data-delete-url="{{ route('trash.users.delete', $user->id) }}"
                            data-item-name="{{ $user->name }}"
                            data-item-type="user"
                        >
                            Delete forever
                        </button>

                    </div>

                </div>

            @empty

                <p class="text-muted text-center mb-0 py-3">
                    No deleted users.
                </p>

            @endforelse

        </div>
    </div>

</div>


{{-- Blogs Section --}}
<div class="mb-4">

    <h5 class="mb-3">Blogs</h5>

    <div class="card">
        <div class="card-body">

            @forelse($blogs as $blog)

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">

                    {{-- Blog Information --}}
                    <div>
                        <strong>{{ $blog->title }}</strong>

                        <div class="small text-muted">
                            by {{ $blog->user->name ?? 'Unknown author' }}
                            · Deleted {{ $blog->deleted_at->diffForHumans() }}
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex gap-2">

                        <form
                            action="{{ route('trash.blogs.restore', $blog->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn btn-sm btn-outline-success">
                                Restore
                            </button>
                        </form>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            data-bs-toggle="modal"
                            data-bs-target="#permanentDeleteModal"
                            data-delete-url="{{ route('trash.blogs.delete', $blog->id) }}"
                            data-item-name="{{ $blog->title }}"
                            data-item-type="blog"
                        >
                            Delete forever
                        </button>

                    </div>

                </div>

            @empty

                <p class="text-muted text-center mb-0 py-3">
                    No deleted blogs.
                </p>

            @endforelse

        </div>
    </div>

</div>


{{-- Permanent Delete Confirmation Modal --}}
<div class="modal fade" id="permanentDeleteModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete forever?</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body">
                <p id="permanentDeleteMessage" class="mb-0"></p>
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <form id="permanentDeleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Delete forever
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>


{{-- Modal Script --}}
<script>
    const permanentDeleteModal = document.getElementById('permanentDeleteModal');

    permanentDeleteModal.addEventListener('show.bs.modal', function (event) {

        const button = event.relatedTarget;

        const deleteUrl = button.getAttribute('data-delete-url');
        const itemName = button.getAttribute('data-item-name');
        const itemType = button.getAttribute('data-item-type');

        document.getElementById('permanentDeleteForm').action = deleteUrl;

        let message = '';

        if (itemType === 'user') {
            message = 'Are you sure you want to permanently delete ' + itemName +
                '? Their blogs and comments will also be removed.';
        } else {
            message = 'Are you sure you want to permanently delete "' + itemName +
                '"? This action cannot be undone.';
        }

        document.getElementById('permanentDeleteMessage').textContent = message;

    });
</script>

@endsection