@extends('layouts.app')

@section('title', 'Departments')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Departments</h2>
            <p class="text-muted mb-0">Manage your company departments</p>
        </div>

        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            + Add New Department
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Departments Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            @if ($departments->count() > 0)

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Department Name</th>
                                <th>Branch</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($departments as $department)

                                <tr>
                                    <td>{{ $department->id }}</td>

                                    <td class="fw-semibold">
                                        {{ $department->departmentName }}
                                    </td>

                                    <td>
                                        {{ $department->branch?->branchName }}
                                    </td>

                                    <td>
                                        <a href="{{ route('departments.show', $department->id) }}"
                                           class="btn btn-sm btn-info text-white">
                                            View
                                        </a>

                                        <a href="{{ route('departments.edit', $department->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('departments.destroy', $department->id) }}"
                                              method="POST"
                                              class="d-inline">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this department?')">
                                                Delete
                                            </button>

                                        </form>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                {{ $departments->links() }}

            @else

                <div class="text-center py-5">
                    <h5 class="text-muted">No departments found</h5>

                    <p class="text-muted">
                        Start by adding your first department.
                    </p>

                    <a href="{{ route('departments.create') }}" class="btn btn-primary">
                        Add New Department
                    </a>
                </div>

            @endif

        </div>
    </div>

@endsection
