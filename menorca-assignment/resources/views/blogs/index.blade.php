@extends('common.main')

@section('content')

<h3 class="mb-4">Blogs</h3>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Description</th>
                <th>Author</th>
                <th>Created</th>
            </tr>
        </thead>

        <tbody>
            @forelse($blogs as $blog)
                <tr>
                    <td>{{ $blog->title }}</td>
                    <td>{{ $blog->description }}</td>
                    <td>{{ $blog->user->name ?? 'Unknown' }}</td>
                    <td>
                        {{ $blog->created_at
                            ? \Carbon\Carbon::parse($blog->created_at)->format('M d, Y')
                            : 'N/A' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No blogs found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection