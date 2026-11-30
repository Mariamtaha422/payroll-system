@extends('layouts.app')

@section('content')

<div class="container">
    <h3>Add New Employee</h3>

    <form action="{{ route('employees.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Employee Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            @error('phone') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- Employee Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Enter Employee Email"
            >
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Employee Photo</label>
            <input type="file" name="photo" class="form-control"
                   accept="image/*" onchange="imageFilePreview(this)">
            @error('photo') <div class="text-danger">{{ $message }}</div> @enderror

            <img id="imagePreview" src="" width="150"
                 style="display:none; margin-top:10px;" alt="Preview">
        </div>

        <div class="mb-3">
            <label class="form-label">Branch</label>
            <select name="branch_id" id="branch_id" class="form-control">
                <option value="">Select Branch</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}"
                        {{ old('branch_id') == $branch->id ? 'selected' : '' }}>
                        {{ $branch->branchName }}
                    </option>
                @endforeach
            </select>
            @error('branch_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Department</label>
            <select name="department_id" id="department_id" class="form-control">
                <option value="">Select Department</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        data-branch="{{ $department->branch_id }}"
                        {{ old('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->departmentName }}
                    </option>
                @endforeach
            </select>
            @error('department_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Job Title</label>
            <select name="job_title_id" id="job_title_id" class="form-control">
                <option value="">Select Job Title</option>
                @foreach($jobTitles as $jobTitle)
                    <option value="{{ $jobTitle->id }}"
                        data-branch="{{ $jobTitle->branch_id }}"
                        {{ old('job_title_id') == $jobTitle->id ? 'selected' : '' }}>
                        {{ $jobTitle->jobName }}
                    </option>
                @endforeach
            </select>
            @error('job_title_id') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>

<script>
    function imageFilePreview(inputFile) {
        if (inputFile.files && inputFile.files[0]) {
            let reader = new FileReader();

            reader.onload = function (e) {
                let preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            };

            reader.readAsDataURL(inputFile.files[0]);
        }
    }

    function filterOptions() {
        let branchId = document.getElementById('branch_id').value;

        ['department_id', 'job_title_id'].forEach(function (id) {
            let select = document.getElementById(id);

            Array.from(select.options).forEach(function (option) {
                if (option.dataset.branch) {
                    option.hidden = option.dataset.branch !== branchId;
                }
            });

            if (select.selectedOptions[0]?.hidden) {
                select.value = '';
            }
        });
    }

    document.getElementById('branch_id').addEventListener('change', filterOptions);
    filterOptions();
</script>

@endsection
