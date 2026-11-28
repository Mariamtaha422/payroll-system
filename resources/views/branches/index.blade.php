
@extends('layouts.app')

@section('title', 'Branches')

@section('content')

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Branches</h2>
            <p class="text-muted mb-0">Manage your company branches</p>
        </div>

        <a href="{{ route('branches.create') }}" class="btn btn-primary">
            + Add New Branch
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if ($branches->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Branch Name</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($branches as $branch)
                                <tr>
                                    <td>{{ $branch->id }}</td>
                                    <td class="fw-semibold">{{ $branch->branchName }}</td>
                                    <td>{{ $branch->address }}</td>

                                    <td>
                                        <a href="{{ route('branches.show', $branch->id) }}"
                                           class="btn btn-sm btn-info text-white">Show</a>

                                        <a href="{{ route('branches.edit', $branch->id) }}"
                                           class="btn btn-sm btn-warning">Edit</a>

                                        <form action="{{ route('branches.destroy', $branch->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this branch?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{ $branches->links() }}

            @else
                <div class="text-center py-5">
                    <h5 class="text-muted">No branches found</h5>
                    <p class="text-muted">Start by adding your first branch.</p>
                    <a href="{{ route('branches.create') }}" class="btn btn-primary">
                        Add New Branch
                    </a>
                </div>
            @endif

        </div>
    </div>

@endsection
