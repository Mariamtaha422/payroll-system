
@extends('layouts.app')

@section('content')

<div class="container">
    <div class="card">
        <div class="card-header">
            <h4>Employee Details</h4>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>ID:</strong>
                {{ $employee->id }}
            </div>

            <div class="mb-3">
                <strong>Name:</strong>
                {{ $employee->name }}
            </div>

            <div class="mb-3">
                <strong>Phone:</strong>
                {{ $employee->phone }}
            </div>

            <div class="mb-3">
                <strong>Photo:</strong>
                <br>

                @if($employee->photo)
                    <img
                        src="{{ asset('employeeImage/' . $employee->photo) }}"
                        width="150"
                        height="150"
                        style="object-fit: cover;"
                        alt="Employee Photo"
                    >
                @else
                    No Photo
                @endif
            </div>

            <div class="mb-3">
                <strong>Branch:</strong>
                {{ $employee->branch?->branchName ?? 'Not assigned' }}
            </div>

            <div class="mb-3">
                <strong>Department:</strong>
                {{ $employee->department?->departmentName ?? 'Not assigned' }}
            </div>

            <div class="mb-3">
                <strong>Job Title:</strong>
                {{ $employee->jobTitle?->jobName ?? 'Not assigned' }}
            </div>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-warning">
                Edit
            </a>

        </div>
    </div>
</div>

@endsection
