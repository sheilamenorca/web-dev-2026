@extends('common.main')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Blogs</h3>
    <a href="{{ route('blogs.create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i> New blog
    </a>
</div>

<div class="mb-3">
        <form action="{{ route('blogs.index') }}" method="GET">
            <div class="row g-2 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="q" class="form-control" placeholder="Search title" value="{{ request('q') }}">
                </div>

                <div class="col-md-3">
                    <select name="user_id" class="form-select">
                        <option value="">All authors</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="category_id" class="form-select">
                        <option value="">All categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-1">
                    <button type="submit" class="btn btn-dark w-100">Filter</button>
                </div>
            </div>
        </form>
</div>


<div class="row g-3">
    @forelse($blogs as $blog)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100" style="min-height: 170px;">
                <div class="card-body p-3 d-flex flex-column">
                    @if($blog->category)
                        <div class="mb-2">
                            <span class="badge rounded-pill" style="background-color: #eeeaff; color: #6554a4; font-weight: 500;">
                                {{ $blog->category->name }}
                            </span>
                        </div>
                    @endif

                    <h5 class="card-title fw-bold mb-1">
                        <a href="{{ route('blogs.show', $blog->id) }}" class="text-decoration-none text-dark">
                            {{ $blog->title }}
                        </a>
                    </h5>

                    <p class="card-text text-secondary mb-3">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>

                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                        <span class="text-muted">
                            {{ $blog->user->name ?? 'Unknown author' }} · {{ $blog->created_at->format('M d') }}
                        </span>

                        <div class="d-flex align-items-center gap-2">
                            <a href="{{ route('blogs.edit', $blog->id) }}"
                                class="text-primary text-decoration-none">
                                Edit
                            </a>

                            <button type="button"
                                class="btn btn-link text-danger text-decoration-none p-0"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteBlog{{ $blog->id }}">
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <x-delete-modal
            id="deleteBlog{{ $blog->id }}"
            title="Delete blog?"
            message="Are you sure you want to move {{ $blog->title }} to Trash? This blog can be restored later."
            action="{{ route('blogs.destroy', $blog->id) }}"
        />

    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-muted py-5">
                    <i class="bi bi-journal-text fs-1 d-block mb-2"></i>
                    No blogs found.
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="d-flex justify-content-start mt-4">
    <ul class="pagination pagination-md mb-0">
        @if ($blogs->onFirstPage())
            <li class="page-item disabled">
                <span class="page-link">‹</span>
            </li>
        @else
            <li class="page-item">
                <a class="page-link" href="{{ $blogs->previousPageUrl() }}">‹</a>
            </li>
        @endif

        @foreach ($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
            <li class="page-item">
                @if ($blogs->currentPage() == $page)
                    <span class="page-link text-white border-dark" style="background-color: #212529;">
                        {{ $page }}
                    </span>
                @else
                    <a class="page-link text-dark bg-white" href="{{ $url }}">
                        {{ $page }}
                    </a>
                @endif
            </li>
        @endforeach

        @if ($blogs->hasMorePages())
            <li class="page-item">
                <a class="page-link text-dark bg-white" href="{{ $blogs->nextPageUrl() }}">›</a>
            </li>
        @else
            <li class="page-item disabled">
                <span class="page-link">›</span>
            </li>
        @endif
    </ul>
</div>

@endsection