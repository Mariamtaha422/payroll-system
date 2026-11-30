<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    // عرض جميع الموظفين
    public function index()
    {
        $employees = Employee::with([
            'branch',
            'department',
            'jobTitle',
        ])->latest()->paginate(10);

        return view('employees.index', compact('employees'));
    }


    // عرض صفحة إضافة موظف
    public function create()
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();

        return view('employees.create', compact(
            'branches',
            'departments',
            'jobTitles'
        ));
    }


    // حفظ موظف جديد
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',

            'email' => [
                'nullable',
                'email',
                'max:255',
                'unique:employees,email',
            ],

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'branch_id' => 'required|exists:branches,id',

            'department_id' => [
                'required',
                Rule::exists('departments', 'id')
                    ->where('branch_id', $request->branch_id),
            ],

            'job_title_id' => [
                'required',
                Rule::exists('job_titles', 'id')
                    ->where('branch_id', $request->branch_id),
            ],
        ]);

        // رفع الصورة وحفظها داخل Storage
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');

            $photoName = uniqid() . '.' . $photo->extension();

            $photo->storeAs('employeeImage', $photoName, 'public');

            $data['photo'] = $photoName;
        }

        Employee::create($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee added successfully.');
    }


    // عرض بيانات موظف واحد
    public function show(Employee $employee)
    {
        $employee->load([
            'branch',
            'department',
            'jobTitle',
        ]);

        return view('employees.show', compact('employee'));
    }


    // عرض صفحة تعديل موظف
    public function edit(Employee $employee)
    {
        $branches = Branch::all();
        $departments = Department::all();
        $jobTitles = JobTitle::all();

        return view('employees.edit', compact(
            'employee',
            'branches',
            'departments',
            'jobTitles'
        ));
    }


    // تحديث بيانات الموظف
    public function update(Request $request, Employee $employee)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',

            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('employees', 'email')
                    ->ignore($employee->id),
            ],

            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',

            'branch_id' => 'required|exists:branches,id',

            'department_id' => [
                'required',
                Rule::exists('departments', 'id')
                    ->where('branch_id', $request->branch_id),
            ],

            'job_title_id' => [
                'required',
                Rule::exists('job_titles', 'id')
                    ->where('branch_id', $request->branch_id),
            ],
        ]);

        // لو المستخدم اختار صورة جديدة
        if ($request->hasFile('photo')) {

            // حذف الصورة القديمة من Storage
            if ($employee->photo) {
                Storage::disk('public')->delete(
                    'employeeImage/' . $employee->photo
                );
            }

            // حفظ الصورة الجديدة
            $photo = $request->file('photo');

            $photoName = uniqid() . '.' . $photo->extension();

            $photo->storeAs('employeeImage', $photoName, 'public');

            $data['photo'] = $photoName;
        }

        $employee->update($data);

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }


    // حذف موظف
    public function destroy(Employee $employee)
    {
        // حذف صورة الموظف من Storage لو موجودة
        if ($employee->photo) {
            Storage::disk('public')->delete(
                'employeeImage/' . $employee->photo
            );
        }

        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
