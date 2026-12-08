@extends('common.main')

@section('content')

    <table class="table">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Username</th>
                <th scope="col">City</th>
                <th scope="col">Zip</th>
                <th scope="col">Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $users)
                <tr>
                    <th scope="row">{{  $users->id }}</th>
                    <td>{{ $users->first_name }}</td>
                    <td>{{ $users->last_name }}</td>
                    <td>{{ $users->username }}</td>
                    <td>{{ $users->city }}</td>
                    <td>{{ $users->zip }}</td>
                    <td>{{ $users->status->display_name }}</td>
            
            @empty
                <tr>
                    <td colspan="6">
                        No user found.
                    </td>
                </tr>
            @endforelse
            </tr>
        </tbody>
    </table>

@endsection

