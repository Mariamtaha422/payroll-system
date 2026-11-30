
@extends('layouts.app')

@section('title', 'Monthly Salaries')

@section('content')

<div class="container">

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif


    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Monthly Salaries</h2>

            <p class="text-muted mb-0">
                Salary Month: {{ $salaryMonth->monthName }}
            </p>
        </div>

        <div class="d-flex gap-2">

            {{-- Send All Salary Emails --}}
            <form action="{{ route('salaryMonths.sendAllSalaryEmails', $salaryMonth->id) }}"
                  method="POST"
                  onsubmit="return confirm('Are you sure you want to send salary emails to all eligible employees?')">
                @csrf

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-envelope"></i>
                    Send All Emails
                </button>
            </form>

            {{-- Export to Excel --}}
            <a href="{{ route('salaryMonths.export', $salaryMonth->id) }}"
               class="btn btn-success">

                <i class="bi bi-file-earmark-excel"></i>
                Export to Excel

            </a>

            {{-- Back to Salary Months --}}
            <a href="{{ route('salaryMonths.index') }}"
               class="btn btn-secondary">

                Back to Salary Months

            </a>

        </div>
    </div>


    {{-- Salary Summary --}}
    <div class="card mb-4">
        <div class="card-body">

            <h5 class="mb-2">
                Salary Month: {{ $salaryMonth->monthName }}
            </h5>

            <p class="mb-0">
                Total Employees:
                <strong>{{ $employees->count() }}</strong>
            </p>

        </div>
    </div>


    {{-- Employees Salaries Table --}}
    <div class="table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee Full Name</th>
                    <th>Email</th>
                    <th>Salary</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($employees as $employee)

                    @php
                        $salary = $employee->empSalaries->first();
                    @endphp

                    <tr>
                        <td>{{ $employee->id }}</td>

                        <td>
                            {{ $employee->name }}
                        </td>

                        <td>
                            {{ $employee->email ?? 'Not Added' }}
                        </td>

                        <td>
                            @if ($salary)
                                {{ number_format($salary->salaryAmount, 2) }}
                            @else
                                <span class="text-muted">
                                    Not Entered
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($salary && $employee->email)

                                <form action="{{ route('salaryMonths.sendEmployeeSalaryEmail', [
                                    'monthID' => $salaryMonth->id,
                                    'employeeID' => $employee->id
                                ]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Send salary email to {{ addslashes($employee->name) }}?')">

                                    @csrf

                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="bi bi-envelope"></i>
                                        Send Email
                                    </button>

                                </form>

                            @elseif (!$employee->email)

                                <span class="text-muted">
                                    No Email
                                </span>

                            @else

                                <span class="text-muted">
                                    No Salary
                                </span>

                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center">
                            No Employees Found
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
