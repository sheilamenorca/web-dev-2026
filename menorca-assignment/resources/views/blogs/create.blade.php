@extends('common.main')

@section('content')

<h3 class="mb-4">Create blog</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('blogs.add') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Author</label>
        <select name="user_id" class="form-select" required>
            <option value="">Pumili ng author...</option>

            @foreach($users as $user)
                <option value="{{ $user->id }}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control"
            placeholder="Enter blog title" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Description</label>
        <input type="text" name="description" class="form-control"
            placeholder="Enter description" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Body</label>
        <textarea name="body" class="form-control" rows="5"
            placeholder="Isulat dito ang content ng blog..." required></textarea>
    </div>

    <button type="submit" class="btn btn-dark">
        Publish blog
    </button>
</form>
@endsection
