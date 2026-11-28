
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Add New Department</h3>
                </div>

                <div class="card-body">
                    <form action="{{ route('departments.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="departmentName" class="form-label">
                                Department Name
                            </label>

                            <input
                                type="text"
                                name="departmentName"
                                id="departmentName"
                                class="form-control"
                                value="{{ old('departmentName') }}"
                                required
                            >

                            @error('departmentName')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="branch_id" class="form-label">
                                Branch
                            </label>

                            <select
                                name="branch_id"
                                id="branch_id"
                                class="form-select"
                                required
                            >
                                <option value="">Select Branch</option>

                                @foreach ($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->branchName }}
                                    </option>
                                @endforeach
                            </select>

                            @error('branch_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">
                            Save Department
                        </button>

                        <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                            Cancel
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
