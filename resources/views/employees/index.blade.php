@extends('layouts.app')

@section('title', 'Employees')

@section('content')

<div class="container-fluid px-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Employees</h2>
            <p class="text-muted mb-0">
                Manage your company employees and their information.
            </p>
        </div>

        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            + Add New Employee
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Employees Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            @if ($employees->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle employees-table mb-0">

                        <thead class="table-dark">
                            <tr>
                                <th class="col-id">ID</th>
                                <th class="col-photo">Photo</th>
                                <th class="col-name">Name</th>
                                <th class="col-phone">Phone</th>
                                <th class="col-email">Email</th>
                                <th class="col-branch">Branch</th>
                                <th class="col-department">Department</th>
                                <th class="col-job">Job Title</th>
                                <th class="col-actions">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($employees as $employee)

                                <tr>
                                    <td>{{ $employee->id }}</td>

                                    {{-- Employee Photo --}}
                                    <td>
                                        @if($employee->photo)
                                            <img
                                                src="{{ asset('storage/employeeImage/' . $employee->photo) }}"
                                                class="employee-photo"
                                                alt="Employee Photo"
                                            >
                                        @else
                                            <span class="text-muted small">No Photo</span>
                                        @endif
                                    </td>

                                    <td class="employee-name">
                                        {{ $employee->name }}
                                    </td>

                                    <td>{{ $employee->phone }}</td>

                                    <td class="email-cell">
                                        {{ $employee->email ?? 'Not Added' }}
                                    </td>

                                    <td>{{ $employee->branch?->branchName }}</td>

                                    <td>{{ $employee->department?->departmentName }}</td>

                                    <td>{{ $employee->jobTitle?->jobName }}</td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route('employees.show', $employee->id) }}"
                                               class="btn btn-info btn-sm text-white action-btn">
                                                View
                                            </a>

                                            <a href="{{ route('employees.edit', $employee->id) }}"
                                               class="btn btn-warning btn-sm action-btn">
                                                Edit
                                            </a>

                                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this employee?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-danger btn-sm action-btn">
                                                    Delete
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- Custom Pagination --}}
                @if ($employees->hasPages())
                    <div class="employees-pagination">

                        {{-- Previous Button --}}
                        @if ($employees->onFirstPage())
                            <span class="pagination-arrow disabled">
                                ‹
                            </span>
                        @else
                            <a href="{{ $employees->previousPageUrl() }}"
                               class="pagination-arrow"
                               aria-label="Previous page">
                                ‹
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($employees->getUrlRange(1, $employees->lastPage()) as $page => $url)

                            @if ($page == $employees->currentPage())
                                <span class="pagination-number active">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="pagination-number">
                                    {{ $page }}
                                </a>
                            @endif

                        @endforeach

                        {{-- Next Button --}}
                        @if ($employees->hasMorePages())
                            <a href="{{ $employees->nextPageUrl() }}"
                               class="pagination-arrow"
                               aria-label="Next page">
                                ›
                            </a>
                        @else
                            <span class="pagination-arrow disabled">
                                ›
                            </span>
                        @endif

                    </div>
                @endif

            @else

                {{-- Empty State --}}
                <div class="text-center py-5">
                    <h5 class="fw-semibold">No Employees Found</h5>
                    <p class="text-muted mb-3">
                        There are no employees available yet.
                    </p>

                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                        + Add New Employee
                    </a>
                </div>

            @endif

        </div>
    </div>

</div>

<style>

/* =========================
   Employees Table
========================= */

.employees-table {
    font-size: 13px;
    white-space: nowrap;
}

.employees-table th {
    font-weight: 600;
    font-size: 13px;
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
}

.employees-table td {
    padding: 10px 8px;
    vertical-align: middle;
    text-align: center;
}

/* Column Widths */

.col-id {
    width: 55px;
}

.col-photo {
    width: 85px;
}

.col-name {
    min-width: 150px;
}

.col-phone {
    min-width: 120px;
}

.col-email {
    min-width: 180px;
}

.col-branch,
.col-department,
.col-job {
    min-width: 125px;
}

.col-actions {
    min-width: 190px;
}

/* Employee Photo */

.employee-photo {
    width: 48px;
    height: 48px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #dee2e6;
}

/* Employee Name */

.employee-name {
    font-weight: 600;
}

.email-cell {
    white-space: normal;
    overflow-wrap: anywhere;
    min-width: 180px;
}

/* =========================
   Action Buttons
========================= */

.action-buttons {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 5px;
    flex-wrap: nowrap;
}

.action-buttons form {
    margin: 0;
}

.action-btn {
    min-width: 58px;
    padding: 5px 7px;
    font-size: 12px;
    font-weight: 500;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

/* =========================
   Custom Pagination
========================= */

.employees-pagination {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 8px;
    margin: 25px 0 12px;
    flex-wrap: wrap;
}

.pagination-arrow,
.pagination-number {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #dedede;
    border-radius: 9px;
    background-color: #fff;
    color: #333;
    text-decoration: none;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.2s ease;
    box-sizing: border-box;
}

/* Active Page */

.pagination-number.active {
    background-color: #ff854d;
    border-color: #ff854d;
    color: #fff;
}

/* Hover */

.pagination-arrow:not(.disabled):hover,
.pagination-number:not(.active):hover {
    border-color: #ff854d;
    color: #ff854d;
    background-color: #fff7f2;
}

/* Disabled Arrows */

.pagination-arrow.disabled {
    color: #adb5bd;
    cursor: not-allowed;
    background-color: #fff;
}

/* =========================
   Responsive Design
========================= */

@media (max-width: 768px) {

    .employees-table {
        font-size: 12px;
    }

    .action-btn {
        min-width: 52px;
        padding: 5px;
        font-size: 11px;
    }
}

@media (max-width: 576px) {

    .employees-pagination {
        gap: 7px;
    }

    .pagination-arrow,
    .pagination-number {
        width: 36px;
        height: 36px;
        font-size: 14px;
        border-radius: 8px;
    }
}

</style>

@endsection
