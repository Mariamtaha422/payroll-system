<?php

namespace App\Exports;

use App\Models\Employee;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MonthlySalariesExport implements FromCollection, WithHeadings
{
    protected $salaryMonthID;

    public function __construct($salaryMonthID)
    {
        $this->salaryMonthID = $salaryMonthID;
    }

    public function collection(): Collection
    {
        $employees = Employee::with([
            'empSalaries' => function ($query) {
                $query->where('salaryMonthID', $this->salaryMonthID);
            }
        ])->get();

        return $employees->map(function ($employee) {

            $salary = $employee->empSalaries->first();

            return [
                'Employee Full Name' => $employee->name,
                'Salary' => $salary
                    ? $salary->salaryAmount
                    : 'Not Entered',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Employee Full Name',
            'Salary',
        ];
    }
}
