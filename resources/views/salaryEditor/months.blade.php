
@extends('layouts.app')

@section('title', 'Salary Months')

@section('content')

<div class="container-fluid">

    {{-- Page Header --}}
    <div class="mb-4">
        <h2 class="fw-bold text-dark mb-1">Salary Months</h2>
        <p class="text-muted mb-0">
            Select an open salary month to enter employee salaries.
        </p>
    </div>

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Salary Months Card --}}
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-header bg-white border-0 p-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                <div>
                    <h5 class="fw-bold text-dark mb-1">
                        Available Salary Months
                    </h5>

                    <small class="text-muted">
                        Choose a month to continue
                    </small>
                </div>

                <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">
                    {{ $salaryMonths->count() }} Open Months
                </span>

            </div>
        </div>

        <div class="card-body p-4">

            @if ($salaryMonths->isEmpty())

                <div class="text-center py-5">

                    <i class="bi bi-calendar-x text-secondary"
                       style="font-size: 45px;"></i>

                    <h5 class="fw-bold text-dark mt-3">
                        No Open Salary Months
                    </h5>

                    <p class="text-muted mb-0">
                        There are currently no open salary months available.
                        Please contact the administrator.
                    </p>

                </div>

            @else

                <div class="table-responsive">

                    <table class="table align-middle table-hover">

                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Salary Month</th>
                                <th>Saved Salaries</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($salaryMonths as $month)

                                <tr>

                                    <td class="text-muted">
                                        {{ $month->id }}
                                    </td>

                                    <td class="fw-semibold text-dark">
                                        <i class="bi bi-calendar3 text-primary me-2"></i>
                                        {{ $month->monthName }}
                                    </td>

                                    <td>
                                        <span class="fw-semibold">
                                            {{ $month->emp_salaries_count }}
                                        </span>
                                        <small class="text-muted">
                                            Salaries
                                        </small>
                                    </td>

                                    <td>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                            <i class="bi bi-unlock me-1"></i>
                                            Open
                                        </span>
                                    </td>

                                    <td class="text-end">

                                        <a
                                            href="{{ route('salaryEditor.index', ['salaryMonth' => $month->id]) }}"
                                            class="btn btn-primary btn-sm px-3"
                                        >
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Enter Salaries
                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</div>

<style>
    .table thead th {
        color: #475569;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        padding: 15px;
    }

    .table tbody td {
        color: #334155;
        font-size: 14px;
        padding: 16px 15px;
    }

    .table tbody tr:last-child td {
        border-bottom: none;
    }

    .table tbody tr:hover {
        background-color: #F8FAFC;
    }

    .table .btn-primary {
        background-color: #2563EB;
        border-color: #2563EB;
        border-radius: 7px;
    }

    .table .btn-primary:hover {
        background-color: #1D4ED8;
        border-color: #1D4ED8;
    }
</style>

@endsection
