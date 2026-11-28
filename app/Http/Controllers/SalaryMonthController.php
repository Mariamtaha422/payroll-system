<?php

namespace App\Http\Controllers;

use App\Models\SalaryMonth;
use Illuminate\Http\Request;

class SalaryMonthController extends Controller
{
    // عرض جميع شهور المرتبات
    public function index()
    {
        $salaryMonths = SalaryMonth::latest()->paginate(10);

        return view('salaryMonths.index', compact('salaryMonths'));
    }

    // إضافة شهر مرتب جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'monthName' => ['required', 'string', 'max:45', 'unique:salary_months,monthName'],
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

        // التأكد من عدم وجود مرتبات محفوظة لهذا الشهر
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
}
