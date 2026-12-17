@extends('common.main')

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card mb-3">
    <div class="card-body p-3">
        <h4 class="fw-bold mb-2">{{ $blog->title }}</h4>

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <small class="text-muted">
                {{ $blog->user->name ?? 'Unknown author' }}
            </small>

            @if($blog->category)
                <span class="badge rounded-pill" style="background-color: #eeeaff; color: #6554a4; font-weight: 500;">
                    {{ $blog->category->name }}
                </span>
            @endif

            @foreach($blog->tags as $tag)
                <a href="{{ route('blogs.index', ['tag_id' => $tag->id]) }}"
                    class="badge rounded-pill text-decoration-none"
                    style="background-color: #e5f0fa; color: #456b8a; font-weight: 500;">
                    #{{ $tag->name }}
                </a>
            @endforeach

            <small class="text-muted">
                · {{ $blog->created_at->format('M d, Y') }}
            </small>
        </div>

        <div>
            {!! $blog->body !!}
        </div>
    </div>
</div>

<div class="mb-3">
    <h6 class="fw-bold mb-3">Comments ({{ $blog->comments->count() }})</h6>

    @forelse($blog->comments as $comment)
        <div class="card mb-2">
            <div class="card-body p-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $comment->user->name ?? 'Unknown user' }}</strong>
                        <small class="text-muted">
                            · {{ $comment->created_at->diffForHumans() }}
                        </small>
                    </div>

                    <button type="button"
                        class="btn btn-link text-danger text-decoration-none p-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteComment{{ $comment->id }}">
                        Delete
                    </button>
                </div>

                <p class="mb-0 mt-1">
                    {{ $comment->body }}
                </p>
            </div>
        </div>

        <x-delete-modal
            id="deleteComment{{ $comment->id }}"
            title="Delete comment?"
            message="Are you sure you want to delete this comment?"
            action="{{ route('comments.destroy', [$blog->id, $comment->id]) }}"
        />

    @empty
        <p class="text-muted">No comments yet.</p>
    @endforelse
</div>

<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('comments.store', $blog->id) }}" method="POST">
            @csrf

            <div class="mb-2">
                <label class="form-label">Comment as</label>

                <select name="user_id" class="form-select" style="max-width: 250px;">
                    <option value="">Select user</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>

                @error('user_id')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-2">
                <label class="form-label">Your comment</label>

                <textarea
                    name="body"
                    class="form-control"
                    rows="3"
                    maxlength="1000"
                    placeholder="Write your comment..."
                >{{ old('body') }}</textarea>

                @error('body')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-dark">
                Post comment
            </button>
        </form>
    </div>
</div>

@endsection