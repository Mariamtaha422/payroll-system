
@extends('layouts.app')

@section('content')

<div class="container">

    <h3>Edit Job Title</h3>

    <form action="{{ route('job-titles.update', $jobTitle->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="jobName" class="form-label">Job Title</label>

            <input
                type="text"
                name="jobName"
                id="jobName"
                class="form-control"
                value="{{ old('jobName', $jobTitle->jobName) }}"
            >

            @error('jobName')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="branch_id" class="form-label">Branch</label>

            <select name="branch_id" id="branch_id" class="form-control">
                <option value="">Select Branch</option>

                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}"
                        {{ old('branch_id', $jobTitle->branch_id) == $branch->id ? 'selected' : '' }}>
                        {{ $branch->branchName }}
                    </option>
                @endforeach
            </select>

            @error('branch_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            Update
        </button>

        <a href="{{ route('job-titles.index') }}" class="btn btn-secondary">
            Back
        </a>

    </form>

</div>

@endsection
