
@extends('layouts.app')

@section('title', 'System Login')

@section('content')

<div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">

    {{-- Login Icon --}}
    <div class="text-center mb-4">

        <div class="d-inline-flex align-items-center justify-content-center
                    bg-primary bg-opacity-10 rounded-circle mb-3"
             style="width: 75px; height: 75px;">

            <svg xmlns="http://www.w3.org/2000/svg"
                 width="38" height="38"
                 fill="#0d6efd"
                 viewBox="0 0 16 16">
                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                <path d="M14 14s-1-4-6-4-6 4-6 4v1h12v-1z"/>
            </svg>

        </div>

        <h2 class="fw-bold mb-2">System Login</h2>

        <p class="text-secondary mb-0">
            Sign in to your account
        </p>

    </div>

    {{-- Error Message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Login Form --}}
    <form action="{{ route('checkLogin') }}" method="POST">

        @csrf

        {{-- Login Name --}}
        <div class="mb-3">

            <label class="form-label fw-semibold">
                Login Name
            </label>

            <div class="input-group">

                <span class="input-group-text bg-light">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18" height="18"
                         fill="currentColor"
                         viewBox="0 0 16 16">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                        <path d="M14 14s-1-4-6-4-6 4-6 4v1h12v-1z"/>
                    </svg>
                </span>

                <input
                    type="text"
                    name="loginName"
                    class="form-control"
                    placeholder="Enter your login name"
                    value="{{ old('loginName') }}"
                >

            </div>

            @error('loginName')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- Password --}}
        <div class="mb-4">

            <label class="form-label fw-semibold">
                Password
            </label>

            <div class="input-group">

                <span class="input-group-text bg-light">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18" height="18"
                         fill="currentColor"
                         viewBox="0 0 16 16">
                        <path d="M8 1a3 3 0 0 0-3 3v2h6V4a3 3 0 0 0-3-3z"/>
                        <path d="M3 6h10a1 1 0 0 1 1 1v7a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1z"/>
                    </svg>
                </span>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                >

            </div>

            @error('password')
                <div class="text-danger small mt-1">
                    {{ $message }}
                </div>
            @enderror

        </div>

        {{-- Login Button --}}
        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            Login
        </button>

    </form>

</div>

@endsection
