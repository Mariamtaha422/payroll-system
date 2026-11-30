
@extends('layouts.app')

@section('content')

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Employees</h3>

        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            Add Employee
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Branch</th>
                    <th>Department</th>
                    <th>Job Title</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>

                        <td>
                            @if($employee->photo)
                                <img
                                    src="{{ asset('storage/employeeImage/' . $employee->photo) }}"
                                    width="60"
                                    height="60"
                                    style="object-fit: cover;"
                                    alt="Employee Photo"
                                >
                            @else
                                No Photo
                            @endif
                        </td>

                        <td>{{ $employee->name }}</td>
                        <td>{{ $employee->phone }}</td>
                        <td>{{ $employee->email ?? 'Not Added' }}</td>
                        <td>{{ $employee->branch?->branchName }}</td>
                        <td>{{ $employee->department?->departmentName }}</td>
                        <td>{{ $employee->jobTitle?->jobName }}</td>

                        <td>
                            <a href="{{ route('employees.show', $employee->id) }}"
                               class="btn btn-info btn-sm">Show</a>

                            <a href="{{ route('employees.edit', $employee->id) }}"
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No Employees Found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $employees->links() }}
</div>

@endsection
