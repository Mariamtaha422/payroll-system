<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmpSalary;
use App\Models\SalaryMonth;
use App\Models\Branch;
use App\Models\Department;
use App\Models\JobTitle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SalaryEditorController extends Controller
{
    // عرض الموظفين والبحث حسب الشهر المختار
    public function index(Request $request)
    {
        // شهور المرتبات المفتوحة فقط
        $salaryMonths = SalaryMonth::where('openned', true)->get();

        // تحديد الشهر المختار أو أول شهر مفتوح
        $requestedMonthId = $request->input(
            'salaryMonthID',
            $salaryMonths->first()?->id
        );

        // التأكد من أن الشهر المختار مفتوح
        $selectedMonth = $salaryMonths->firstWhere(
            'id',
            (int) $requestedMonthId
        );

        // لو الشهر المختار غير موجود أو مغلق، نختار أول شهر مفتوح
        if (!$selectedMonth) {
            $selectedMonth = $salaryMonths->first();
        }

        $selectedMonthId = $selectedMonth?->id;

        // قوائم الفلاتر
        $branches = Branch::orderBy('branchName')->get();

        $departments = Department::orderBy('departmentName')->get();

        $jobTitles = JobTitle::orderBy('jobName')->get();

        // استعلام الموظفين مع تحميل المرتبات المحفوظة للشهر المختار
        $employeesQuery = Employee::with([
            'branch',
            'department',
            'jobTitle',

            'empSalaries' => function ($query) use ($selectedMonthId) {
                $query->where('salaryMonthID', $selectedMonthId);
            }
        ]);

        // البحث باسم الموظف
        if ($request->filled('name')) {
            $employeesQuery->where(
                'name',
                'like',
                '%' . $request->name . '%'
            );
        }

        // فلترة الفرع
        if ($request->filled('branch_id')) {
            $employeesQuery->where('branch_id', $request->branch_id);
        }

        // فلترة القسم
        if ($request->filled('department_id')) {
            $employeesQuery->where('department_id', $request->department_id);
        }

        // فلترة الوظيفة
        if ($request->filled('job_title_id')) {
            $employeesQuery->where('job_title_id', $request->job_title_id);
        }

        // عرض الموظفين الذين ليس لديهم مرتب محفوظ في الشهر المختار
        if ($request->boolean('has_no_salary') && $selectedMonthId) {
            $employeesQuery->whereDoesntHave(
                'empSalaries',
                function ($query) use ($selectedMonthId) {
                    $query->where('salaryMonthID', $selectedMonthId);
                }
            );
        }

        // تنفيذ الاستعلام
        $employees = $employeesQuery->get();

        return view('salaryEditor.index', compact(
            'employees',
            'salaryMonths',
            'branches',
            'departments',
            'jobTitles',
            'selectedMonthId'
        ));
    }

    // حفظ مرتبات الموظفين
    public function store(Request $request)
    {
        $validated = $request->validate([
            'salaryMonthID' => [
                'required',
                Rule::exists('salary_months', 'id')
                    ->where('openned', true),
            ],

            'salaries' => ['required', 'array', 'min:1'],

            'salaries.*' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        // التأكد من أن أرقام الموظفين موجودة بالفعل
        $employeeIds = array_keys($validated['salaries']);

        $existingEmployeeIds = Employee::whereIn('id', $employeeIds)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->all();

        if (count($existingEmployeeIds) !== count($employeeIds)) {
            return back()
                ->withErrors([
                    'salaries' => 'Invalid employee selected.'
                ])
                ->withInput();
        }

        // حفظ المرتبات بدون تكرار سجل الموظف في نفس الشهر
        DB::transaction(function () use ($validated) {

            foreach ($validated['salaries'] as $employeeId => $salaryAmount) {

                EmpSalary::updateOrCreate(
                    [
                        'empID' => $employeeId,
                        'salaryMonthID' => $validated['salaryMonthID'],
                    ],
                    [
                        'salaryAmount' => $salaryAmount,
                    ]
                );
            }
        });

        // الاحتفاظ بفلاتر البحث بعد الحفظ
        $filters = $request->only([
            'branch_id',
            'department_id',
            'job_title_id',
            'name',
            'has_no_salary',
        ]);

        $filters['salaryMonthID'] = $validated['salaryMonthID'];

        return redirect()
            ->route('salaryEditor.index', $filters)
            ->with('success', 'All employee salaries saved successfully.');
    }
}
