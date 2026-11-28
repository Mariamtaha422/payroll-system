
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')

<div class="container-fluid">

    {{-- Dashboard Header --}}
    <div class="mb-4">
        <h2 class="fw-bold">Admin Dashboard</h2>
        <p class="text-muted">
            Welcome, {{ session('fullName') }}!
            Here's an overview of your Payroll System.
        </p>
    </div>

    {{-- General Statistics --}}
    <h5 class="fw-bold mb-3">General Overview</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('employees.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Employees</h6>
                        <h2 class="fw-bold text-primary">{{ $employeesCount }}</h2>
                        <span class="small text-muted">Manage Employees</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('branches.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Branches</h6>
                        <h2 class="fw-bold text-success">{{ $branchesCount }}</h2>
                        <span class="small text-muted">Manage Branches</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('departments.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Departments</h6>
                        <h2 class="fw-bold text-info">{{ $departmentsCount }}</h2>
                        <span class="small text-muted">Manage Departments</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6 col-lg-3">
            <a href="{{ route('job-titles.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Job Titles</h6>
                        <h2 class="fw-bold text-warning">{{ $jobTitlesCount }}</h2>
                        <span class="small text-muted">Manage Job Titles</span>
                    </div>
                </div>
            </a>
        </div>

    </div>

    {{--
    System Management

    <h5 class="fw-bold mb-3">System Management</h5>

    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <a href="{{ route('systemUsers.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">System Users</h6>
                        <h2 class="fw-bold">{{ $systemUsersCount }}</h2>
                        <span class="small text-muted">Manage System Users</span>
                    </div>
                </div>
            </a>
        </div>

        <div class="col-md-6">
            <a href="{{ route('salaryMonths.index') }}" class="text-decoration-none text-dark">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h6 class="text-muted">Salary Months</h6>
                        <h2 class="fw-bold">{{ $salaryMonthsCount }}</h2>
                        <span class="small text-muted">Manage Salary Months</span>
                    </div>
                </div>
            </a>
        </div>

    </div>


    Salary Overview

    <h5 class="fw-bold mb-3">Salary Overview</h5>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Open Salary Months</h6>
                    <h2 class="fw-bold text-success">{{ $openSalaryMonths }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Closed Salary Months</h6>
                    <h2 class="fw-bold text-danger">{{ $closedSalaryMonths }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <h6 class="text-muted">Saved Salaries</h6>
                    <h2 class="fw-bold text-primary">{{ $salariesCount }}</h2>
                </div>
            </div>
        </div>

    </div>

    --}}

</div>

@endsection
