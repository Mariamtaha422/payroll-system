
@extends('layouts.app')

@section('title', 'Edit Branch')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-7">

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning py-3">
                <h4 class="mb-0">Edit Branch</h4>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('branches.update', $branch->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Branch Name</label>
                        <input type="text" name="branchName"
                            class="form-control"
                            value="{{ old('branchName', $branch->branchName) }}">

                        @error('branchName')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address</label>
                        <input type="text" name="address"
                            class="form-control"
                            value="{{ old('address', $branch->address) }}">

                        @error('address')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-warning">Update Branch</button>
                    <a href="{{ route('branches.index') }}" class="btn btn-secondary">Cancel</a>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
