<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Payroll System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            min-width: 180px;
            max-width: 450px;
            min-height: 100vh;
            background-color: #212529;
            flex: 0 0 250px;
            position: relative;
        }

        /* Sidebar Resize Handle */
        .sidebar-resizer {
            position: absolute;
            top: 0;
            right: -3px;
            width: 6px;
            height: 100%;
            cursor: col-resize;
            z-index: 1000;
            transition: background-color 0.2s ease;
        }

        .sidebar-resizer:hover {
            background-color: #bfc5ce;
        }

        /* Sidebar Links */
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 18px;
            border-radius: 6px;
            transition: all 0.2s ease;
            position: relative;
        }

        .sidebar .nav-link:hover {
            background-color: #343a40;
            color: white;
        }

        /* Active Sidebar Link */
        .sidebar .nav-link.active {
            background-color: #3569b8;
            color: white;
            font-weight: 600;
            box-shadow: inset 4px 0 0 #8bb8ff;
        }

        .main-content {
            flex: 1;
            min-width: 0;
        }

        /* Dashboard Cards */
        .dashboard-stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .dashboard-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08) !important;
        }

        /* Dashboard Charts */
        .dashboard-chart-container {
            position: relative;
            width: 100%;
            height: 320px;
        }

        .dashboard-salary-chart-container {
            position: relative;
            width: 100%;
            height: 350px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-width: 100%;
                max-width: 100%;
                min-height: auto;
                flex-basis: auto;
            }

            .layout {
                flex-direction: column;
            }

            .sidebar-resizer {
                display: none;
            }

            .main-content {
                padding: 1rem !important;
            }

            .dashboard-chart-container {
                height: 280px;
            }

            .dashboard-salary-chart-container {
                height: 300px;
            }
        }
    </style>
</head>

<body class="bg-light">

@if (request()->routeIs('signin'))

    {{-- Login Page Without Sidebar --}}
    <main class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="w-100" style="max-width: 400px;">
            @yield('content')
        </div>
    </main>

@else

    {{-- Main Layout With Sidebar --}}
    <div class="d-flex layout">

        {{-- Sidebar --}}
        <aside class="sidebar p-3">

            <a href="{{ session('loginRole') == 'adminRole' ? route('admin.index') : route('salaryEditor.index') }}"
               class="text-white text-decoration-none fs-4 fw-bold d-block mb-4">
                Payroll System
            </a>

            <div class="text-secondary small mb-3">
                Welcome, {{ session('fullName') }}
            </div>

            <ul class="nav nav-pills flex-column gap-2">

                @if (session('loginRole') == 'adminRole')

                    <li class="nav-item">
                        <a href="{{ route('admin.index') }}"
                           class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}"
                           @if(request()->routeIs('admin.index')) aria-current="page" @endif>
                            Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('systemUsers.index') }}"
                           class="nav-link {{ request()->routeIs('systemUsers.*') ? 'active' : '' }}"
                           @if(request()->routeIs('systemUsers.*')) aria-current="page" @endif>
                            System Users
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('branches.index') }}"
                           class="nav-link {{ request()->routeIs('branches.*') ? 'active' : '' }}"
                           @if(request()->routeIs('branches.*')) aria-current="page" @endif>
                            Branches
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('departments.index') }}"
                           class="nav-link {{ request()->routeIs('departments.*') ? 'active' : '' }}"
                           @if(request()->routeIs('departments.*')) aria-current="page" @endif>
                            Departments
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('job-titles.index') }}"
                           class="nav-link {{ request()->routeIs('job-titles.*') ? 'active' : '' }}"
                           @if(request()->routeIs('job-titles.*')) aria-current="page" @endif>
                            Job Titles
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('employees.index') }}"
                           class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}"
                           @if(request()->routeIs('employees.*')) aria-current="page" @endif>
                            Employees
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('salaryMonths.index') }}"
                           class="nav-link {{ request()->routeIs('salaryMonths.*') ? 'active' : '' }}"
                           @if(request()->routeIs('salaryMonths.*')) aria-current="page" @endif>
                            Salary Months
                        </a>
                    </li>

                @elseif (session('loginRole') == 'salaryEditorRole')

                    <li class="nav-item">
                        <a href="{{ route('salaryEditor.index') }}"
                           class="nav-link {{ request()->routeIs('salaryEditor.*') ? 'active' : '' }}"
                           @if(request()->routeIs('salaryEditor.*')) aria-current="page" @endif>
                            Salary Editor
                        </a>
                    </li>

                @endif

                <li class="nav-item mt-4">
                    <a href="{{ route('logout') }}" class="btn btn-outline-light w-100">
                        Logout
                    </a>
                </li>

            </ul>

            {{-- Sidebar Resize Handle --}}
            <div class="sidebar-resizer" id="sidebarResizer"></div>

        </aside>

        {{-- Main Content --}}
        <main class="main-content p-4">
            @yield('content')
        </main>

    </div>

@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- Sidebar Resize Script --}}
<script>
    const sidebar = document.querySelector('.sidebar');
    const resizer = document.getElementById('sidebarResizer');

    if (sidebar && resizer) {

        let isResizing = false;

        resizer.addEventListener('pointerdown', function (e) {
            if (window.innerWidth <= 768) return;

            isResizing = true;

            document.body.style.userSelect = 'none';
            document.body.style.cursor = 'col-resize';

            resizer.setPointerCapture(e.pointerId);
        });

        resizer.addEventListener('pointermove', function (e) {
            if (!isResizing) return;

            let newWidth = e.clientX - sidebar.getBoundingClientRect().left;

            newWidth = Math.max(180, Math.min(newWidth, 450));

            sidebar.style.width = newWidth + 'px';
            sidebar.style.flexBasis = newWidth + 'px';
        });

        function stopResizing() {
            isResizing = false;
            document.body.style.userSelect = '';
            document.body.style.cursor = '';
        }

        resizer.addEventListener('pointerup', stopResizing);
        resizer.addEventListener('pointercancel', stopResizing);
    }
</script>

{{-- Auto Hide Alerts with Close Button --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const alerts = document.querySelectorAll('.alert');

        alerts.forEach(function (alert) {

            if (!alert.querySelector('.btn-close')) {

                alert.classList.add('alert-dismissible', 'fade', 'show');

                const closeButton = document.createElement('button');

                closeButton.type = 'button';
                closeButton.className = 'btn-close';
                closeButton.setAttribute('aria-label', 'Close');

                closeButton.addEventListener('click', function () {
                    alert.remove();
                });

                alert.appendChild(closeButton);
            }

            setTimeout(function () {

                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';

                setTimeout(function () {
                    alert.remove();
                }, 500);

            }, 3000);

        });

    });
</script>

{{-- Page Specific Scripts --}}
@stack('scripts')

</body>
</html>
