
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="card">
        <div class="card-header">
            <h4>Job Title Details</h4>
        </div>

        <div class="card-body">

            <p>
                <strong>ID:</strong>
                {{ $jobTitle->id }}
            </p>

            <p>
                <strong>Job Title:</strong>
                {{ $jobTitle->jobName }}
            </p>

            <p>
                <strong>Branch:</strong>
                {{ $jobTitle->branch?->branchName ?? 'Not assigned' }}
            </p>

            <a href="{{ route('job-titles.index') }}" class="btn btn-secondary">
                Back
            </a>

            <a href="{{ route('job-titles.edit', $jobTitle->id) }}"
               class="btn btn-warning">
                Edit
            </a>

        </div>
    </div>

</div>

@endsection
