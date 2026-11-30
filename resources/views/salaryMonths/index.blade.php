
@extends('layouts.app')

@section('content')
<div class="container">

    <h2 class="mb-4">Salary Months</h2>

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

    {{-- Add Salary Month --}}
    <div class="card mb-4">
        <div class="card-header">
            Add New Salary Month
        </div>

        <div class="card-body">
            <form action="{{ route('salaryMonths.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Month Name</label>

                    <input
                        type="text"
                        name="monthName"
                        class="form-control"
                        placeholder="MM/YYYY"
                        value="{{ old('monthName') }}"
                    >

                    @error('monthName')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Add Month
                </button>
            </form>
        </div>
    </div>

    {{-- Salary Months Table --}}
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Month Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($salaryMonths as $month)
                <tr>
                    <td>{{ $month->id }}</td>

                    <td>{{ $month->monthName }}</td>

                    <td>
                        @if ($month->openned)
                            <span class="badge bg-success">Open</span>
                        @else
                            <span class="badge bg-danger">Closed</span>
                        @endif
                    </td>

                    <td>
                        <div class="d-flex gap-2">

                            {{-- View Month Salaries --}}
                            <a
                                href="{{ route('salaryMonths.salaries', $month->id) }}"
                                class="btn btn-primary"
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
                                    class="btn {{ $month->openned ? 'btn-danger' : 'btn-success' }}"
                                >
                                    {{ $month->openned ? 'Close Month' : 'Open Month' }}
                                </button>
                            </form>

                            {{-- Delete Month --}}
                            <form
                                action="{{ route('salaryMonths.destroy', $month->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this salary month?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        No Salary Months Found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $salaryMonths->links() }}

</div>

<script>
    setTimeout(function () {
        let message = document.getElementById('successMessage');

        if (message) {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';

            setTimeout(function () {
                message.remove();
            }, 500);
        }
    }, 3000);

    setTimeout(function () {
        let message = document.getElementById('errorMessage');

        if (message) {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';

            setTimeout(function () {
                message.remove();
            }, 500);
        }
    }, 3000);
</script>

@endsection
