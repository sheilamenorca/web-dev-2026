@extends('common.main')

@section('title', isset($blog) ? 'Edit blog' : 'Create blog')

@section('content')

<div class="mb-4">
    <h3 class="mb-0">
        {{ isset($blog) ? 'Edit blog' : 'Create blog' }}
    </h3>
</div>

<form
    action="{{ isset($blog) ? url('/blogs/' . $blog->id) : route('blogs.store') }}"
    method="POST"
    id="blogForm"
>
    @csrf

    @if(isset($blog))
        @method('PUT')
    @endif

    {{-- Author and Category --}}
    <div class="row g-3 mb-3">

        <div class="col-md-6">
            <label for="user_id" class="form-label">
                Author <span class="text-danger">*</span>
            </label>

            <select
                name="user_id"
                id="user_id"
                class="form-select @error('user_id') is-invalid @enderror"
                required
            >
                <option value="">Select author</option>

                @foreach($users as $user)
                    <option
                        value="{{ $user->id }}"
                        {{ old('user_id', $blog->user_id ?? '') == $user->id ? 'selected' : '' }}
                    >
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>

            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label for="category_id" class="form-label">Category</label>

            <select
                name="category_id"
                id="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
            >
                <option value="">No category</option>

                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        {{ old('category_id', $blog->category_id ?? '') == $category->id ? 'selected' : '' }}
                    >
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            @error('category_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>

    {{-- Title --}}
    <div class="mb-3">
        <label for="title" class="form-label">
            Title <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="title"
            id="title"
            class="form-control @error('title') is-invalid @enderror"
            value="{{ old('title', $blog->title ?? '') }}"
            maxlength="255"
            required
        >

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div class="mb-3">
        <label for="description" class="form-label">Description</label>

        <input
            type="text"
            name="description"
            id="description"
            class="form-control @error('description') is-invalid @enderror"
            value="{{ old('description', $blog->description ?? '') }}"
            maxlength="255"
            placeholder="Enter a short description"
        >

        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tags --}}
    <div class="mb-3">
        <label class="form-label d-block">Tags</label>

        <div class="d-flex flex-wrap gap-3">
            @foreach($tags as $tag)
                <div class="form-check">
                    <input
                        type="checkbox"
                        name="tags[]"
                        id="tag_{{ $tag->id }}"
                        class="form-check-input"
                        value="{{ $tag->id }}"
                        {{ in_array($tag->id, old('tags', isset($blog) ? $blog->tags->pluck('id')->toArray() : [])) ? 'checked' : '' }}
                    >

                    <label class="form-check-label" for="tag_{{ $tag->id }}">
                        {{ $tag->name }}
                    </label>
                </div>
            @endforeach
        </div>

        @error('tags')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Blog Content --}}
    <div class="mb-3">
        <label class="form-label">Body</label>

        {{-- Editor Toolbar --}}
        <div class="border rounded-top p-2 bg-light d-flex flex-wrap gap-1">

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="bold" title="Bold">
                <i class="bi bi-type-bold"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="italic" title="Italic">
                <i class="bi bi-type-italic"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="strikeThrough" title="Strikethrough">
                <i class="bi bi-type-strikethrough"></i>
            </button>

            <div class="vr mx-1"></div>

            <select id="headingSelect" class="form-select form-select-sm" style="width: auto;">
                <option value="">Paragraph</option>
                <option value="h1">Heading 1</option>
                <option value="h2">Heading 2</option>
                <option value="h3">Heading 3</option>
            </select>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="formatBlock" data-value="blockquote" title="Quote">
                <i class="bi bi-quote"></i>
            </button>

            <div class="vr mx-1"></div>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="insertUnorderedList" title="Bullet list">
                <i class="bi bi-list-ul"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="insertOrderedList" title="Numbered list">
                <i class="bi bi-list-ol"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary" id="insertLink" title="Insert link">
                <i class="bi bi-link-45deg"></i>
            </button>

            <div class="vr mx-1"></div>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="undo" title="Undo">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary" data-command="redo" title="Redo">
                <i class="bi bi-arrow-clockwise"></i>
            </button>

        </div>

        {{-- Editable Area --}}
        <div
            id="blogEditor"
            class="form-control rounded-top-0"
            contenteditable="true"
            style="min-height: 250px; overflow-y: auto;"
        >{!! old('body', $blog->body ?? '') !!}</div>

        {{-- Hidden field that stores the HTML --}}
        <input
            type="hidden"
            name="body"
            id="body"
        >

        @error('body')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Buttons --}}
    <div class="d-flex align-items-center gap-3 mt-4">

        <button type="submit" class="btn btn-dark">
            {{ isset($blog) ? 'Save changes' : 'Publish blog' }}
        </button>

        <a href="{{ route('blogs.index') }}" class="text-secondary text-decoration-none">
            Cancel
        </a>

    </div>

</form>

{{-- Rich Text Editor Script --}}
<script>
    const editor = document.getElementById('blogEditor');
    const bodyInput = document.getElementById('body');
    const blogForm = document.getElementById('blogForm');

    // Apply toolbar commands
    document.querySelectorAll('[data-command]').forEach(button => {
        button.addEventListener('click', function () {
            editor.focus();

            const command = this.dataset.command;
            const value = this.dataset.value || null;

            document.execCommand(command, false, value);
        });
    });

    // Apply heading
    document.getElementById('headingSelect').addEventListener('change', function () {
        if (this.value) {
            editor.focus();
            document.execCommand('formatBlock', false, this.value);
        }

        this.value = '';
    });

    // Insert link
    document.getElementById('insertLink').addEventListener('click', function () {
        const url = prompt('Enter the URL:');

        if (url) {
            editor.focus();
            document.execCommand('createLink', false, url);
        }
    });

    // Copy editor content to hidden input before submitting
    blogForm.addEventListener('submit', function () {
        bodyInput.value = editor.innerHTML;
    });
</script>

@endsection