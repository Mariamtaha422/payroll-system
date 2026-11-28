<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmpSalary extends Model
{
    protected $fillable = [
        'empID',
        'salaryMonthID',
        'salaryAmount',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'empID');
    }

    public function salaryMonth()
    {
        return $this->belongsTo(SalaryMonth::class, 'salaryMonthID');
    }
}
