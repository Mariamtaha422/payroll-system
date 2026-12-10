<?php

namespace App\Http\Controllers;

use App\Models\SalaryMonth;
use App\Models\Employee;
use App\Jobs\SendSalaryEmail;
use Illuminate\Http\Request;

class SalaryMonthController extends Controller
{
    // عرض جميع شهور المرتبات
    public function index()
    {
        $salaryMonths = SalaryMonth::latest()->paginate(10);

        return view('salaryMonths.index', compact('salaryMonths'));
    }


    // عرض جميع الموظفين ومرتباتهم في شهر معين للأدمن
    public function salaries($id)
    {
        $salaryMonth = SalaryMonth::findOrFail($id);

        $employees = Employee::with([
            'empSalaries' => function ($query) use ($id) {
                $query->where('salaryMonthID', $id);
            }
        ])->get();

        return view('salaryMonths.salaries', compact(
            'salaryMonth',
            'employees'
        ));
    }


    // إضافة شهر مرتب جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'monthName' => [
                'required',
                'string',
                'max:45',
                'unique:salary_months,monthName'
            ],
        ]);

        SalaryMonth::create([
            'monthName' => $validated['monthName'],
            'openned' => false,
        ]);

        return redirect()
            ->route('salaryMonths.index')
            ->with('success', 'Salary month created successfully.');
    }


    // فتح الشهر أو قفله
    public function toggleStatus($id)
    {
        $salaryMonth = SalaryMonth::findOrFail($id);

        $salaryMonth->openned = !$salaryMonth->openned;
        $salaryMonth->save();

        return redirect()
            ->route('salaryMonths.index')
            ->with('success', 'Salary month status updated successfully.');
    }


    // حذف شهر المرتبات
    public function destroy($id)
    {
        $salaryMonth = SalaryMonth::findOrFail($id);

        if ($salaryMonth->empSalaries()->exists()) {
            return redirect()
                ->route('salaryMonths.index')
                ->with('error', 'Cannot delete this month because it has saved salaries.');
        }

        $salaryMonth->delete();

        return redirect()
            ->route('salaryMonths.index')
            ->with('success', 'Salary month deleted successfully.');
    }


    // إرسال مرتب موظف واحد
    public function sendEmployeeSalaryEmail($monthID, $employeeID)
    {
        $salaryMonth = SalaryMonth::findOrFail($monthID);

        $employee = Employee::findOrFail($employeeID);

        if (!$employee->email) {
            return back()->with('error', 'This employee does not have an email address.');
        }

        $hasSalary = $employee->empSalaries()
            ->where('salaryMonthID', $monthID)
            ->exists();

        if (!$hasSalary) {
            return back()->with('error', 'No saved salary for this employee in this month.');
        }

        SendSalaryEmail::dispatch($employee->id, $salaryMonth->id);

        return back()->with('success', 'Salary email added to the queue successfully.');
    }


    // إرسال مرتبات جميع الموظفين بالتتابع
    public function sendAllSalaryEmails($monthID)
    {
        $salaryMonth = SalaryMonth::findOrFail($monthID);

        $employees = Employee::whereNotNull('email')
            ->where('email', '!=', '')
            ->whereHas('empSalaries', function ($query) use ($monthID) {
                $query->where('salaryMonthID', $monthID);
            })
            ->get();

        if ($employees->isEmpty()) {
            return back()->with('error', 'No employees with email and saved salary were found.');
        }

        foreach ($employees as $index => $employee) {

            SendSalaryEmail::dispatch(
                $employee->id,
                $salaryMonth->id
            )->delay(now()->addSeconds($index * 20));
        }

        return back()->with(
            'success',
            $employees->count() . ' salary emails added to the queue. One email will be scheduled every 20 seconds.'
        );
    }
}
