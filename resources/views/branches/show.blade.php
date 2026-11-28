
@extends('layouts.app')

@section('title', 'Branch Details')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-info text-white py-3">
                <h4 class="mb-0">Branch Details</h4>
            </div>

            <div class="card-body p-4">

                <div class="mb-3">
                    <label class="text-muted">Branch ID</label>
                    <h5>{{ $branch->id }}</h5>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="text-muted">Branch Name</label>
                    <h5>{{ $branch->branchName }}</h5>
                </div>

                <hr>

                <div class="mb-3">
                    <label class="text-muted">Address</label>
                    <h5>{{ $branch->address }}</h5>
                </div>

                <a href="{{ route('branches.index') }}" class="btn btn-secondary">
                    Back to Branches
                </a>

                <a href="{{ route('branches.edit', $branch->id) }}" class="btn btn-warning">
                    Edit Branch
                </a>

            </div>
        </div>

    </div>
</div>

@endsection
