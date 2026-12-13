@extends('common.main')

@section('title', 'Blogs')

@section('content')

{{-- Page Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">Blogs</h3>

    <a href="{{ url('/blogs/create') }}" class="btn btn-dark">
        <i class="bi bi-plus-lg me-1"></i> New blog
    </a>
</div>

{{-- Search and Filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ url('/blogs') }}" method="GET">
            <div class="row g-2 align-items-end">

                {{-- Search --}}
                <div class="col-md-4">
                    <label class="form-label">Search</label>
                    <input
                        type="text"
                        name="q"
                        class="form-control"
                        placeholder="Search blog title"
                        value="{{ request('q') }}"
                    >
                </div>

                {{-- Author Filter --}}
                <div class="col-md-3">
                    <label class="form-label">Author</label>
                    <select name="user_id" class="form-select">
                        <option value="">All authors</option>

                        @foreach($users as $user)
                            <option
                                value="{{ $user->id }}"
                                {{ request('user_id') == $user->id ? 'selected' : '' }}
                            >
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Category Filter --}}
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-select">
                        <option value="">All categories</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                {{ request('category_id') == $category->id ? 'selected' : '' }}
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Buttons --}}
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-funnel me-1"></i> Filter
                    </button>

                    <a href="{{ url('/blogs') }}" class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- Blog Cards --}}
<div class="row g-3">

    @forelse($blogs as $blog)

        <div class="col-md-6 col-lg-4">
            <div class="card h-100">

                <div class="card-body d-flex flex-column">

                    {{-- Category --}}
                    @if($blog->category)
                        <div class="mb-2">
                            <span class="badge rounded-pill" style="background-color: #eeeaff; color: #6554a4; font-weight: 500;">
                                {{ $blog->category->name }}
                            </span>
                        </div>
                    @endif

                    {{-- Blog Title --}}
                    <h5 class="card-title">
                        <a
                            href="{{ route('blogs.show', $blog->id) }}"
                            class="text-decoration-none text-dark"
                        >
                            {{ $blog->title }}
                        </a>
                    </h5>

                    {{-- Short Description --}}
                    <p class="card-text text-secondary">
                        {{ \Illuminate\Support\Str::limit($blog->description, 90) }}
                    </p>

                    <div class="mt-auto">

                        <hr>

                        {{-- Author and Date --}}
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <small class="text-muted">
                                {{ $blog->user->name ?? 'Unknown author' }}
                            </small>

                            <small class="text-muted">
                                {{ $blog->created_at->format('M d, Y') }}
                            </small>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2">

                            <a
                                href="{{ route('blogs.edit', $blog->id) }}"
                                class="btn btn-sm btn-outline-primary"
                            >
                                Edit
                            </a>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteBlogModal"
                                data-delete-url="{{ route('blogs.destroy', $blog->id) }}"
                                data-blog-title="{{ $blog->title }}"
                            >
                                Delete
                            </button>

                        </div>

                    </div>

                </div>
            </div>
        </div>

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

{{-- Pagination --}}
<div class="d-flex justify-content-center mt-4">
    {{ $blogs->links() }}
</div>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteBlogModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title">Delete blog?</h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>
            </div>

            <div class="modal-body">
                <p id="deleteBlogMessage" class="mb-0"></p>
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-outline-secondary"
                    data-bs-dismiss="modal"
                >
                    Cancel
                </button>

                <form id="deleteBlogForm" method="POST">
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
    const deleteBlogModal = document.getElementById('deleteBlogModal');

    deleteBlogModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;

        const deleteUrl = button.getAttribute('data-delete-url');
        const blogTitle = button.getAttribute('data-blog-title');

        document.getElementById('deleteBlogForm').action = deleteUrl;

        document.getElementById('deleteBlogMessage').textContent =
            'Are you sure you want to move "' + blogTitle + '" to Trash? This blog can be restored later.';
    });
</script>

@endsection
