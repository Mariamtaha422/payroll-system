
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Departments</h2>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <a href="{{ route('departments.create') }}" class="btn btn-primary mb-3">
        Add New Department
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Department Name</th>
                <th>Branch</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($departments as $department)
                <tr>
                    <td>{{ $department->id }}</td>
                    <td>{{ $department->departmentName }}</td>
                    <td>{{ $department->branch->branchName }}</td>

                    <td>
                        <a href="{{ route('departments.show', $department->id) }}"
                           class="btn btn-info btn-sm">
                            View
                        </a>

                        <a href="{{ route('departments.edit', $department->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('departments.destroy', $department->id) }}"
                              method="POST"
                              class="d-inline">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        No departments found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $departments->links() }}
</div>
@endsection
