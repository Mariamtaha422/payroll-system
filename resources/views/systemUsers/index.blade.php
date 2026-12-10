@extends('layouts.app')

@section('title', 'System Users')

@section('content')

<div class="container-fluid px-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">System Users</h2>
            <p class="text-muted mb-0">
                Manage system users and their access roles.
            </p>
        </div>

        <a href="{{ route('systemUsers.create') }}" class="btn btn-primary">
            + Add New User
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- System Users Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if ($systemUsers->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-dark">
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
                                    <td class="fw-semibold">{{ $user->fullName }}</td>
                                    <td>{{ $user->loginName }}</td>
                                    <td>
                                        @if ($user->role == 'adminRole')
                                            <span class="badge bg-primary">Admin</span>
                                        @elseif ($user->role == 'salaryEditorRole')
                                            <span class="badge bg-info text-dark">Salary Editor</span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $user->role }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-3">
                    {{ $systemUsers->links() }}
                </div>

            @else

                {{-- Empty State --}}
                <div class="text-center py-5">
                    <h5 class="fw-semibold">No System Users Found</h5>
                    <p class="text-muted mb-3">
                        There are no users available yet.
                    </p>

                    <a href="{{ route('systemUsers.create') }}" class="btn btn-primary">
                        + Add New User
                    </a>
                </div>

            @endif

        </div>
    </div>

</div>

@endsection
