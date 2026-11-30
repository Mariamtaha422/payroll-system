<?php

namespace App\Mail;

use App\Models\Employee;
use App\Models\SalaryMonth;
use App\Models\EmpSalary;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MonthlySalaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $employee;
    public $salaryMonth;
    public $salary;

    /**
     * Create a new message instance.
     */
    public function __construct(
        Employee $employee,
        SalaryMonth $salaryMonth,
        EmpSalary $salary
    ) {
        $this->employee = $employee;
        $this->salaryMonth = $salaryMonth;
        $this->salary = $salary;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Monthly Salary - ' . $this->salaryMonth->monthName
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.monthly-salary',
            with: [
                'employee' => $this->employee,
                'salaryMonth' => $this->salaryMonth,
                'salary' => $this->salary,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
