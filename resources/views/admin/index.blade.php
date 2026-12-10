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

    {{-- General Overview --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-3">General Overview</h4>

        <div class="row g-3">

            {{-- Employees --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dashboard-stat-card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Employees</p>
                            <h3 class="fw-bold mb-0">{{ $employeesCount }}</h3>
                        </div>
                        <i class="bi bi-people-fill fs-1 text-primary"></i>
                    </div>
                </div>
            </div>

            {{-- Branches --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dashboard-stat-card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Branches</p>
                            <h3 class="fw-bold mb-0">{{ $branchesCount }}</h3>
                        </div>
                        <i class="bi bi-building fs-1 text-success"></i>
                    </div>
                </div>
            </div>

            {{-- Departments --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dashboard-stat-card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Departments</p>
                            <h3 class="fw-bold mb-0">{{ $departmentsCount }}</h3>
                        </div>
                        <i class="bi bi-diagram-3-fill fs-1 text-warning"></i>
                    </div>
                </div>
            </div>

            {{-- Job Titles --}}
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card dashboard-stat-card shadow-sm border-0 h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-1">Job Titles</p>
                            <h3 class="fw-bold mb-0">{{ $jobTitlesCount }}</h3>
                        </div>
                        <i class="bi bi-person-badge-fill fs-1 text-info"></i>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Dashboard Charts --}}
    <div class="mb-4">
        <h4 class="fw-bold mb-3">Statistics & Reports</h4>

        <div class="row g-4">

            {{-- Employees by Branch --}}
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Employees by Branch</h5>

                        <div class="dashboard-chart-container">
                            <canvas id="employeesByBranchChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Employees by Department --}}
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Employees by Department</h5>

                        <div class="dashboard-chart-container">
                            <canvas id="employeesByDepartmentChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Monthly Salary Overview --}}
            <div class="col-12 col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Monthly Salary Overview</h5>

                        <div class="dashboard-chart-container">
                            <canvas id="monthlySalaryChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Get real data from Laravel Controller
    const branchLabels = @json($employeesByBranch->pluck('label')->values());
    const branchData = @json($employeesByBranch->pluck('total')->values());

    const departmentLabels = @json($employeesByDepartment->pluck('label')->values());
    const departmentData = @json($employeesByDepartment->pluck('total')->values());

    const salaryLabels = @json($monthlySalaryOverview->pluck('label')->values());
    const salaryData = @json($monthlySalaryOverview->pluck('total')->values());

    Chart.defaults.font.family = 'Arial, sans-serif';
    Chart.defaults.color = '#6c757d';

    // Employees by Branch - Bar Chart
    new Chart(document.getElementById('employeesByBranchChart'), {
        type: 'bar',
        data: {
            labels: branchLabels,
            datasets: [{
                label: 'Employees',
                data: branchData,
                backgroundColor: '#3569b8',
                borderRadius: 6,
                maxBarThickness: 45
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Employees by Department - Doughnut Chart
    new Chart(document.getElementById('employeesByDepartmentChart'), {
        type: 'doughnut',
        data: {
            labels: departmentLabels,
            datasets: [{
                data: departmentData,
                backgroundColor: [
                    '#3569b8',
                    '#20a779',
                    '#f0ad4e',
                    '#dc3545',
                    '#6f42c1',
                    '#17a2b8',
                    '#fd7e14',
                    '#6c757d',
                    '#e83e8c',
                    '#198754',
                    '#6610f2',
                    '#adb5bd'
                ],
                borderWidth: 2,
                borderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 10,
                        padding: 10
                    }
                }
            }
        }
    });

    // Monthly Salary Overview - Line Chart
    new Chart(document.getElementById('monthlySalaryChart'), {
        type: 'line',
        data: {
            labels: salaryLabels,
            datasets: [{
                label: 'Total Salaries',
                data: salaryData,
                borderColor: '#20a779',
                backgroundColor: 'rgba(32, 167, 121, 0.12)',
                fill: true,
                tension: 0.3,
                pointRadius: 4,
                pointBackgroundColor: '#20a779'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>

@endpush
