@extends('layouts.app')

@section('title', 'Salary Months')

@section('content')

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Salary Months</h2>
            <p class="text-muted mb-0">Manage employee salary months</p>
        </div>
    </div>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success" id="successMessage">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger" id="errorMessage">
            {{ session('error') }}
        </div>
    @endif

    {{-- Add New Salary Month --}}
    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Add New Salary Month</h5>
        </div>

        <div class="card-body">

            <form action="{{ route('salaryMonths.store') }}" method="POST">
                @csrf

                <div class="row align-items-end">

                    <div class="col-md-6 mb-3 mb-md-0">
                        <label class="form-label fw-semibold">Month Name</label>

                        <input
                            type="text"
                            name="monthName"
                            class="form-control"
                            placeholder="MM/YYYY"
                            value="{{ old('monthName') }}"
                        >

                        @error('monthName')
                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-primary">
                            + Add Month
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- Salary Months Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            @if ($salaryMonths->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Month Name</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($salaryMonths as $month)

                                <tr>
                                    <td>{{ $month->id }}</td>

                                    <td class="fw-semibold">
                                        {{ $month->monthName }}
                                    </td>

                                    <td>
                                        @if ($month->openned)
                                            <span class="badge bg-success">Open</span>
                                        @else
                                            <span class="badge bg-danger">Closed</span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex gap-2 flex-wrap">

                                            {{-- View Month Salaries --}}
                                            <a
                                                href="{{ route('salaryMonths.salaries', $month->id) }}"
                                                class="btn btn-sm btn-info text-white"
                                            >
                                                View Salaries
                                            </a>

                                            {{-- Open / Close Month --}}
                                            <form
                                                action="{{ route('salaryMonths.toggleStatus', $month->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm {{ $month->openned ? 'btn-danger' : 'btn-success' }}"
                                                >
                                                    {{ $month->openned ? 'Close Month' : 'Open Month' }}
                                                </button>
                                            </form>

                                            {{-- Delete Month --}}
                                            <form
                                                action="{{ route('salaryMonths.destroy', $month->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this salary month?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-outline-danger">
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

                {{-- Pagination --}}
                {{ $salaryMonths->links() }}

            @else

                <div class="text-center py-5">
                    <h5 class="text-muted">No Salary Months Found</h5>

                    <p class="text-muted">
                        Start by adding your first salary month.
                    </p>
                </div>

            @endif

        </div>
    </div>

    {{-- Auto Hide Success and Error Messages --}}
    <script>
        setTimeout(function () {

            let messages = [
                document.getElementById('successMessage'),
                document.getElementById('errorMessage')
            ];

            messages.forEach(function (message) {

                if (message) {
                    message.style.transition = 'opacity 0.5s';
                    message.style.opacity = '0';

                    setTimeout(function () {
                        message.remove();
                    }, 500);
                }

            });

        }, 3000);
    </script>

@endsection
