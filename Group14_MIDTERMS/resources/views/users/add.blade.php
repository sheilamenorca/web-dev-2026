@extends('common.main')

@section('content')

    <div class="mb-4">
        <h3 class="mb-0">
            @if(isset($user))
                Edit user
            @else
                Add user
            @endif
        </h3>
    </div>

    @if(isset($user))
        <form action="{{ route('users.update', $user->id) }}" method="POST" novalidate>
        @csrf
        @method('PUT')
    @else
        <form action="{{ route('users.store') }}" method="POST" novalidate>
        @csrf
    @endif

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>

            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name ?? '') }}" maxlength="255" required>

            @error('name')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>

            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email ?? '') }}" maxlength="255" required>

            @error('email')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
            @enderror
        </div>


        <div class="mb-3">
            <label for="status_id" class="form-label">Status</label>

            <select name="status_id" id="status_id" class="form-select @error('status_id') is-invalid @enderror">
                <option value="">No status</option>

                @foreach($statuses as $status)
                    <option value="{{ $status->id }}"> {{ $status->display_name }}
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

        <div class="d-flex align-items-center gap-3 mt-4">

            <button type="submit" class="btn btn-dark">
                @if(isset($user))
                    Save changes
                @else
                    Save user
                @endif
            </button>

            <a href="{{ route('users.index') }}" class="text-secondary text-decoration-none"> Cancel </a>

        </div>

    </form>

@endsection