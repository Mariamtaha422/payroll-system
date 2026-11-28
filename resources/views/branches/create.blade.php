
@extends('layouts.app')

@section('title', 'Add Branch')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h4 class="mb-0">Add New Branch</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('branches.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branchName"
                            class="form-control"
                            value="{{ old('branchName') }}"
                            placeholder="Enter branch name">

                        @error('branchName')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address"
                            class="form-control"
                            value="{{ old('address') }}"
                            placeholder="Enter branch address">

                        @error('address')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save Branch</button>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
