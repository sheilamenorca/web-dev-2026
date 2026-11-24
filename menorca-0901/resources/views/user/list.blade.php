@extends('common.main')

@section('content')

    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">First</th>
                <th scope="col">Last</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $users)
                <tr>
                    <th scope="row">{{  $users->id }}</th>
                    <td></td>
                    <td>{{  $users->last_name  }}</td>
            
            @empty
                <tr>
                    <td colspan="3">
                        No user found.
                    </td>
                </tr>
            @endforelse
            </tr>
        </tbody>
    </table>

@endsection

