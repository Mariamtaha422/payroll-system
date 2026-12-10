<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Department;
use App\Models\JobTitle;
use App\Models\Employee;
use App\Models\systemUser;
use App\Models\SalaryMonth;
use App\Models\EmpSalary;

class AdminController extends Controller
{
    public function index()
    {
        // General Statistics
        $branchesCount = Branch::count();
        $departmentsCount = Department::count();
        $jobTitlesCount = JobTitle::count();
        $employeesCount = Employee::count();
        $systemUsersCount = systemUser::count();

        // Salary Statistics
        $salaryMonthsCount = SalaryMonth::count();

        $openSalaryMonths = SalaryMonth::where('openned', true)->count();

        $closedSalaryMonths = SalaryMonth::where('openned', false)->count();

        $salariesCount = EmpSalary::count();

        // Employees by Branch
        $employeesByBranch = Branch::query()
            ->leftJoin('employees', 'branches.id', '=', 'employees.branch_id')
            ->select('branches.branchName as label')
            ->selectRaw('COUNT(employees.id) as total')
            ->groupBy('branches.id', 'branches.branchName')
            ->orderBy('branches.branchName')
            ->get();

        // Employees by Department
        $employeesByDepartment = Department::query()
            ->leftJoin('employees', 'departments.id', '=', 'employees.department_id')
            ->select('departments.departmentName as label')
            ->selectRaw('COUNT(employees.id) as total')
            ->groupBy('departments.id', 'departments.departmentName')
            ->orderBy('departments.departmentName')
            ->get();

        // Monthly Salary Overview
        $monthlySalaryOverview = SalaryMonth::query()
            ->leftJoin(
                'emp_salaries',
                'salary_months.id',
                '=',
                'emp_salaries.salaryMonthID'
            )
            ->select('salary_months.monthName as label')
            ->selectRaw('COALESCE(SUM(emp_salaries.salaryAmount), 0) as total')
            ->groupBy('salary_months.id', 'salary_months.monthName')
            ->orderBy('salary_months.id')
            ->get()
            ->map(function ($month) {
                return [
                    'label' => $month->label,
                    'total' => (float) $month->total,
                ];
            });

        return view('admin.index', compact(
            'branchesCount',
            'departmentsCount',
            'jobTitlesCount',
            'employeesCount',
            'systemUsersCount',
            'salaryMonthsCount',
            'openSalaryMonths',
            'closedSalaryMonths',
            'salariesCount',
            'employeesByBranch',
            'employeesByDepartment',
            'monthlySalaryOverview'
        ));
    }
}
