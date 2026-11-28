<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::with('branch')
            ->latest()
            ->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create(): View
    {
        $branches = Branch::all();

        return view('departments.create', compact('branches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'departmentName' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        Department::create($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department created successfully.');
    }

    public function show(Department $department): View
    {
        $department->load('branch');

        return view('departments.show', compact('department'));
    }

    public function edit(Department $department): View
    {
        $branches = Branch::all();

        return view('departments.edit', compact('department', 'branches'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $validated = $request->validate([
            'departmentName' => ['required', 'string', 'max:255'],
            'branch_id' => ['required', 'exists:branches,id'],
        ]);

        $department->update($validated);

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->delete();

        return redirect()
            ->route('departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}