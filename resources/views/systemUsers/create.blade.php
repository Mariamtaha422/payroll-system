@extends('layouts.app')

@section('content')
    <h2>Add System User</h2>

    <form action="{{ route('systemUsers.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="fullName" class="form-control"
                   value="{{ old('fullName') }}">
            @error('fullName')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Login Name</label>
            <input type="text" name="loginName" class="form-control"
                   value="{{ old('loginName') }}">
            @error('loginName')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control">
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Role</label>
            <select name="role" class="form-select">
                <option value="">Choose Role</option>
                <option value="adminRole">Admin</option>
                <option value="salaryEditorRole">Salary Editor</option>
            </select>
            @error('role')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Save</button>
    </form>
@endsection