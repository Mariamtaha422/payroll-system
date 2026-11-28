@extends('layouts.app')

@section('content')
    <h2>System Users</h2>

    <a href="{{ route('systemUsers.create') }}" class="btn btn-primary mb-3">
        Add User
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Login Name</th>
                <th>Role</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($systemUsers as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->fullName }}</td>
                    <td>{{ $user->loginName }}</td>
                    <td>{{ $user->role }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $systemUsers->links() }}
@endsection