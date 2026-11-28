
@extends('layouts.app')

@section('title', 'Salary Editor')

@section('content')

<div class="container-fluid">

    <h2 class="mb-4 fw-bold text-dark">Salary Editor</h2>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if ($salaryMonths->isEmpty())

        <div class="alert alert-warning">
            No open salary months available.
        </div>

    @else

        {{-- Employee Search --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">

            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold mb-1 text-dark">Employee Search</h5>

                <p class="text-muted small mb-0">
                    Filter employees before entering their salaries
                </p>
            </div>

            <div class="card-body p-4">

                <form action="{{ route('salaryEditor.index', ['salaryMonth' => $selectedMonthId]) }}" method="GET">

                    <div class="row g-3 align-items-end">

                        {{-- Salary Month --}}
                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-semibold">
                                Salary Month
                            </label>

                            <select
                                name="salaryMonthID"
                                class="form-select search-control"
                                required
                            >
                                @foreach ($salaryMonths as $month)
                                    <option
                                        value="{{ $month->id }}"
                                        {{ $selectedMonthId == $month->id ? 'selected' : '' }}
                                    >
                                        {{ $month->monthName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Branch --}}
                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-semibold">
                                Branch
                            </label>

                            <select
                                name="branch_id"
                                class="form-select search-control"
                            >
                                <option value="">All</option>

                                @foreach ($branches as $branch)
                                    <option
                                        value="{{ $branch->id }}"
                                        {{ request('branch_id') == $branch->id ? 'selected' : '' }}
                                    >
                                        {{ $branch->branchName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Department --}}
                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-semibold">
                                Department
                            </label>

                            <select
                                name="department_id"
                                class="form-select search-control"
                            >
                                <option value="">All</option>

                                @foreach ($departments as $department)
                                    <option
                                        value="{{ $department->id }}"
                                        {{ request('department_id') == $department->id ? 'selected' : '' }}
                                    >
                                        {{ $department->departmentName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Job Title --}}
                        <div class="col-xl-2 col-md-6">
                            <label class="form-label fw-semibold">
                                Job Title
                            </label>

                            <select
                                name="job_title_id"
                                class="form-select search-control"
                            >
                                <option value="">All</option>

                                @foreach ($jobTitles as $job)
                                    <option
                                        value="{{ $job->id }}"
                                        {{ request('job_title_id') == $job->id ? 'selected' : '' }}
                                    >
                                        {{ $job->jobName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Employee Name --}}
                        <div class="col-xl-4 col-md-12">
                            <label class="form-label fw-semibold">
                                Employee Name
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control search-control"
                                placeholder="Search by employee name..."
                                value="{{ request('name') }}"
                            >
                        </div>

                        {{-- Has No Salary Yet --}}
                        <div class="col-md-6">

                            <div class="form-check d-flex align-items-center gap-2">
                                <input
                                    class="form-check-input small-checkbox"
                                    type="checkbox"
                                    name="has_no_salary"
                                    value="1"
                                    id="has_no_salary"
                                    {{ request()->boolean('has_no_salary') ? 'checked' : '' }}
                                >

                                <label
                                    class="form-check-label small fw-medium"
                                    for="has_no_salary"
                                >
                                    Has no salary yet
                                </label>
                            </div>

                        </div>

                        {{-- Search Buttons --}}
                        <div class="col-md-6">

                            <div class="d-flex justify-content-md-end gap-2">

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-search me-1"></i>
                                    Search
                                </button>

                                <a
                                    href="{{ route('salaryEditor.index', ['salaryMonth' => $selectedMonthId]) }}"
                                    class="btn btn-light border px-4"
                                >
                                    Reset
                                </a>

                            </div>

                        </div>

                    </div>

                </form>

            </div>
        </div>

        {{-- Employees Salaries --}}
        <form action="{{ route('salaryEditor.store') }}" method="POST">
            @csrf

            <input
                type="hidden"
                name="salaryMonthID"
                value="{{ $selectedMonthId }}"
            >

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold mb-0">Employees Salaries</h5>
                </div>

                <div class="card-body p-4">

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Employee Name</th>
                                    <th>Branch</th>
                                    <th>Department</th>
                                    <th>Job Title</th>
                                    <th>Salary Amount</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($employees as $employee)

                                    <tr>
                                        <td>{{ $employee->id }}</td>

                                        <td class="fw-semibold">
                                            {{ $employee->name }}
                                        </td>

                                        <td>
                                            {{ $employee->branch->branchName ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $employee->department->departmentName ?? 'N/A' }}
                                        </td>

                                        <td>
                                            {{ $employee->jobTitle->jobName ?? 'N/A' }}
                                        </td>

                                        <td>
                                            <input
                                                type="number"
                                                name="salaries[{{ $employee->id }}]"
                                                class="form-control salary-input"
                                                min="0"
                                                step="0.01"
                                                placeholder="Enter Salary"
                                                value="{{ old('salaries.' . $employee->id, $employee->empSalaries->first()?->salaryAmount) }}"
                                            >
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No Employees Found
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    @if ($employees->isNotEmpty())
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-success px-4">
                                <i class="bi bi-save me-1"></i>
                                Save Salaries
                            </button>
                        </div>
                    @endif

                </div>
            </div>

        </form>

    @endif

</div>

<style>
    .search-control {
        min-height: 44px;
        border: 1px solid #DCE3ED;
        border-radius: 8px;
        background-color: #F8FAFC;
    }

    .search-control:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
        background-color: #FFFFFF;
    }

    .small-checkbox {
        width: 16px;
        height: 16px;
        margin-top: 0;
        cursor: pointer;
    }

    .form-check-label {
        color: #475569;
        cursor: pointer;
    }

    .salary-input {
        min-width: 130px;
        border-radius: 8px;
    }

    .table thead th {
        color: #475569;
        font-size: 14px;
        font-weight: 600;
        white-space: nowrap;
    }

    .table tbody td {
        color: #334155;
        font-size: 14px;
    }
</style>

@endsection
