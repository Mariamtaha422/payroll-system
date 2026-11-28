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

        return view('admin.index', compact(
            'branchesCount',
            'departmentsCount',
            'jobTitlesCount',
            'employeesCount',
            'systemUsersCount',
            'salaryMonthsCount',
            'openSalaryMonths',
            'closedSalaryMonths',
            'salariesCount'
        ));
    }
}
