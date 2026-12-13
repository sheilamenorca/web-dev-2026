@extends('common.main')

@section('title', $blog->title)

@section('content')

{{-- Success Message --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Blog Details --}}
<div class="card mb-4">
    <div class="card-body">

        {{-- Blog Title --}}
        <h2 class="mb-2">{{ $blog->title }}</h2>

        {{-- Blog Information --}}
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">

            <small class="text-muted">
                <i class="bi bi-person"></i>
                {{ $blog->user->name ?? 'Unknown author' }}
            </small>

            @if($blog->category)
                <span class="badge text-bg-light border">
                    {{ $blog->category->name }}
                </span>
            @endif

            @foreach($blog->tags as $tag)
                <a
                    href="{{ route('blogs.index', ['tag_id' => $tag->id]) }}"
                    class="badge text-bg-primary text-decoration-none"
                >
                    {{ $tag->name }}
                </a>
            @endforeach

            <small class="text-muted">
                <i class="bi bi-calendar"></i>
                {{ $blog->created_at->format('M d, Y') }}
            </small>

        </div>

        <hr>

        {{-- Blog Body --}}
        <div class="blog-content">
            {!! $blog->body !!}
        </div>

    </div>
</div>


{{-- Comments Section --}}
<div class="mb-4">

    <h5 class="mb-3">
        Comments ({{ $blog->comments->count() }})
    </h5>

    {{-- Comments List --}}
    @forelse($blog->comments as $comment)

        <div class="card mb-2">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">

                    <div>
                        <strong>
                            {{ $comment->user->name ?? 'Unknown user' }}
                        </strong>

                        <small class="text-muted ms-2">
                            {{ $comment->created_at->diffForHumans() }}
                        </small>
                    </div>

                    {{-- Delete Comment --}}
                    <button
                        type="button"
                        class="btn btn-sm btn-link text-danger text-decoration-none p-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteCommentModal"
                        data-delete-url="{{ route('comments.destroy', [$blog->id, $comment->id]) }}"
                    >
                        Delete
                    </button>

                </div>

                <p class="mb-0 mt-2">
                    {{ $comment->body }}
                </p>

            </div>
        </div>

    @empty

        <div class="text-center text-muted py-4">
            No comments yet.
        </div>

    @endforelse

</div>


{{-- Add Comment Form --}}
<div class="card mb-4">
    <div class="card-body">

        <h5 class="mb-3">Add a comment</h5>

        <form
            action="{{ route('comments.store', $blog->id) }}"
            method="POST"
        >
            @csrf

            {{-- Comment As --}}
            <div class="mb-3">

                <label for="user_id" class="form-label">
                    Comment as
                </label>

                <select
                    name="user_id"
                    id="user_id"
                    class="form-select @error('user_id') is-invalid @enderror"
                    required
                >
                    <option value="">Select user</option>

                    @foreach($users as $user)
                        <option
                            value="{{ $user->id }}"
                            {{ old('user_id') == $user->id ? 'selected' : '' }}
                        >
                            {{ $user->name }}
                        </option>
                    @endforeach

                </select>

                @error('user_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            {{-- Comment Text --}}
            <div class="mb-3">

                <label for="body" class="form-label">
                    Your comment
                </label>

                <textarea
                    name="body"
                    id="body"
                    rows="3"
                    maxlength="1000"
                    class="form-control @error('body') is-invalid @enderror"
                    placeholder="Write your comment..."
                    required
                >{{ old('body') }}</textarea>

                <div class="form-text">
                    Maximum of 1,000 characters.
                </div>

                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

            </div>

            <button type="submit" class="btn btn-dark">
                Post comment
            </button>

        </form>

    </div>
</div>


{{-- Delete Comment Confirmation Modal --}}
<div class="modal fade" id="deleteCommentModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete comment?</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this comment?
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <form id="deleteCommentForm" method="POST">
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


{{-- Delete Modal Script --}}
<script>
    const deleteCommentModal = document.getElementById('deleteCommentModal');

    deleteCommentModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const deleteUrl = button.getAttribute('data-delete-url');

        document.getElementById('deleteCommentForm').action = deleteUrl;
    });
</script>

@endsection
