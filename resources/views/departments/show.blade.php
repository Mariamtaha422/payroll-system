
@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Department Details</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p>
                <strong>ID:</strong>
                {{ $department->id }}
            </p>

            <p>
                <strong>Department Name:</strong>
                {{ $department->departmentName }}
            </p>

            <p>
                <strong>Branch:</strong>
                {{ $department->branch->branchName }}
            </p>

            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>
</div>
@endsection
