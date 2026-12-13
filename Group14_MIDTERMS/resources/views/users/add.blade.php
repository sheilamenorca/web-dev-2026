@extends('common.main')

@section('title', isset($user) ? 'Edit user' : 'Add user')

@section('content')

<div class="mb-4">
    <h3 class="mb-0">
        {{ isset($user) ? 'Edit user' : 'Add user' }}
    </h3>
</div>

<form
    action="{{ isset($user) ? route('users.update', $user->id) : route('users.store') }}"
    method="POST"
>
    @csrf

    @if(isset($user))
        @method('PUT')
    @endif

    {{-- Name --}}
    <div class="mb-3">
        <label for="name" class="form-label">Name</label>

        <input
            type="text"
            name="name"
            id="name"
            class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $user->name ?? '') }}"
            maxlength="255"
            required
        >

        @error('name')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>

        <input
            type="email"
            name="email"
            id="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $user->email ?? '') }}"
            maxlength="255"
            required
        >

        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Status --}}
    <div class="mb-3">
        <label for="status_id" class="form-label">Status</label>

        <select
            name="status_id"
            id="status_id"
            class="form-select @error('status_id') is-invalid @enderror"
        >
            <option value="">No status</option>

            @foreach($statuses as $status)
                <option
                    value="{{ $status->id }}"
                    {{ old('status_id', $user->status_id ?? '') == $status->id ? 'selected' : '' }}
                >
                    {{ $status->name }}
                </option>
            @endforeach
        </select>

        @error('status_id')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
    </div>

    {{-- Buttons --}}
    <div class="d-flex align-items-center gap-3 mt-4">

        <button type="submit" class="btn btn-dark">
            {{ isset($user) ? 'Save changes' : 'Save user' }}
        </button>

        <a href="{{ route('users.index') }}" class="text-secondary text-decoration-none">
            Cancel
        </a>

    </div>

</form>

@endsection
