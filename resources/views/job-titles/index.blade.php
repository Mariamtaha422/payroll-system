@extends('layouts.app')

@section('title', 'Job Titles')

@section('content')

<div class="container-fluid px-3">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Job Titles</h2>
            <p class="text-muted mb-0">
                Manage your company job titles.
            </p>
        </div>

        <a href="{{ route('job-titles.create') }}" class="btn btn-primary">
            + Add New Job Title
        </a>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Job Titles Table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-3">

            @if ($jobTitles->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle job-titles-table mb-0">

                        <thead class="table-dark">
                            <tr>
                                <th class="col-id">ID</th>
                                <th class="col-job-name">Job Title</th>
                                <th class="col-branch">Branch</th>
                                <th class="col-actions">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($jobTitles as $jobTitle)

                                <tr>
                                    <td>{{ $jobTitle->id }}</td>

                                    <td class="job-name">
                                        {{ $jobTitle->jobName }}
                                    </td>

                                    <td>
                                        {{ $jobTitle->branch?->branchName }}
                                    </td>

                                    {{-- Actions --}}
                                    <td>
                                        <div class="action-buttons">

                                            <a href="{{ route('job-titles.show', $jobTitle->id) }}"
                                               class="btn btn-info btn-sm text-white action-btn">
                                                View
                                            </a>

                                            <a href="{{ route('job-titles.edit', $jobTitle->id) }}"
                                               class="btn btn-warning btn-sm action-btn">
                                                Edit
                                            </a>

                                            <form action="{{ route('job-titles.destroy', $jobTitle->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Are you sure you want to delete this job title?')">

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
                @if ($jobTitles->hasPages())

                    <div class="job-titles-pagination">

                        {{-- Previous Button --}}
                        @if ($jobTitles->onFirstPage())
                            <span class="pagination-arrow disabled">
                                ‹
                            </span>
                        @else
                            <a href="{{ $jobTitles->previousPageUrl() }}"
                               class="pagination-arrow"
                               aria-label="Previous page">
                                ‹
                            </a>
                        @endif

                        {{-- Page Numbers --}}
                        @foreach ($jobTitles->getUrlRange(1, $jobTitles->lastPage()) as $page => $url)

                            @if ($page == $jobTitles->currentPage())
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
                        @if ($jobTitles->hasMorePages())
                            <a href="{{ $jobTitles->nextPageUrl() }}"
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

                {{-- Results Information --}}
                <div class="text-muted text-center small mt-2">
                    Showing {{ $jobTitles->firstItem() ?? 0 }}
                    to {{ $jobTitles->lastItem() ?? 0 }}
                    of {{ $jobTitles->total() }} results
                </div>

            @else

                {{-- Empty State --}}
                <div class="text-center py-5">
                    <h5 class="fw-semibold">No Job Titles Found</h5>

                    <p class="text-muted mb-3">
                        Start by adding your first job title.
                    </p>

                    <a href="{{ route('job-titles.create') }}" class="btn btn-primary">
                        + Add New Job Title
                    </a>
                </div>

            @endif

        </div>
    </div>

</div>

<style>

/* =========================
   Job Titles Table
========================= */

.job-titles-table {
    font-size: 13px;
    white-space: nowrap;
}

.job-titles-table th {
    font-weight: 600;
    font-size: 13px;
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
}

.job-titles-table td {
    padding: 10px 8px;
    vertical-align: middle;
    text-align: center;
}

/* Column Widths */

.col-id {
    width: 70px;
}

.col-job-name {
    min-width: 180px;
}

.col-branch {
    min-width: 180px;
}

.col-actions {
    min-width: 190px;
}

/* Job Name */

.job-name {
    font-weight: 600;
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

.job-titles-pagination {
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

    .job-titles-table {
        font-size: 12px;
    }

    .action-btn {
        min-width: 52px;
        padding: 5px;
        font-size: 11px;
    }
}

@media (max-width: 576px) {

    .job-titles-pagination {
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
