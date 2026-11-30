<?php

namespace App\Jobs;

use App\Mail\MonthlySalaryMail;
use App\Models\Employee;
use App\Models\SalaryMonth;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendSalaryEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    protected $employeeID;
    protected $salaryMonthID;

    /**
     * Create a new job instance.
     */
    public function __construct($employeeID, $salaryMonthID)
    {
        $this->employeeID = $employeeID;
        $this->salaryMonthID = $salaryMonthID;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get Employee
        $employee = Employee::find($this->employeeID);

        // Get Salary Month
        $salaryMonth = SalaryMonth::find($this->salaryMonthID);

        // Check Employee and Salary Month
        if (!$employee || !$salaryMonth || !$employee->email) {
            return;
        }

        // Get Employee Salary for Selected Month
        $salary = $employee->empSalaries()
            ->where('salaryMonthID', $this->salaryMonthID)
            ->first();

        // Do not send email if salary is not entered
        if (!$salary) {
            return;
        }

        // Send Salary Email
        Mail::to($employee->email)->send(
            new MonthlySalaryMail(
                $employee,
                $salaryMonth,
                $salary
            )
        );
    }
}
