
@extends('layouts.app')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Job Titles</h3>

        <a href="{{ route('job-titles.create') }}" class="btn btn-primary">
            Add Job Title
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
                    <th>Job Title</th>
                    <th>Branch</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($jobTitles as $jobTitle)
                    <tr>
                        <td>{{ $jobTitle->id }}</td>
                        <td>{{ $jobTitle->jobName }}</td>
                        <td>{{ $jobTitle->branch?->branchName }}</td>

                        <td>
                            <a href="{{ route('job-titles.show', $jobTitle->id) }}"
                               class="btn btn-info btn-sm">
                                Show
                            </a>

                            <a href="{{ route('job-titles.edit', $jobTitle->id) }}"
                               class="btn btn-warning btn-sm">
                                Edit
                            </a>

                            <form action="{{ route('job-titles.destroy', $jobTitle->id) }}"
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
                        <td colspan="4" class="text-center">
                            No Job Titles Found
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $jobTitles->links() }}

</div>

@endsection
