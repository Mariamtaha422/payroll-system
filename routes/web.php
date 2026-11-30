<?php

use App\Http\Controllers\BranchController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\JobTitleController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\SystemUserController;
use App\Http\Controllers\systemLogin;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SalaryEditorController;
use App\Http\Controllers\SalaryMonthController;
use App\Exports\MonthlySalariesExport;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;


// Welcome Page
Route::get('/', function () {
    return view('welcome');
});


// Relationships
Route::get('/branches/relationships', [BranchController::class, 'relationships'])
    ->name('branches.relationships');


// Authentication Routes
Route::get('/signin', [systemLogin::class, 'loginPage'])
    ->name('signin');

Route::post('/checkLogin', [systemLogin::class, 'checkLogin'])
    ->name('checkLogin');

Route::get('/logout', [systemLogin::class, 'logout'])
    ->name('logout');


// Admin Routes
Route::middleware('AdminRole')->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])
        ->name('admin.index');

    Route::resource('systemUsers', SystemUserController::class);

    Route::resource('branches', BranchController::class);

    Route::resource('departments', DepartmentController::class);

    Route::resource('job-titles', JobTitleController::class);

    Route::resource('employees', EmployeeController::class);


    // Salary Months
    Route::get('/salaryMonths', [SalaryMonthController::class, 'index'])
        ->name('salaryMonths.index');

    Route::post('/salaryMonths', [SalaryMonthController::class, 'store'])
        ->name('salaryMonths.store');

    Route::patch('/salaryMonths/{id}/toggleStatus', [SalaryMonthController::class, 'toggleStatus'])
        ->name('salaryMonths.toggleStatus');

    Route::delete('/salaryMonths/{id}', [SalaryMonthController::class, 'destroy'])
        ->name('salaryMonths.destroy');


    // View Salaries of a Selected Month
    Route::get('/salaryMonths/{id}/salaries', [SalaryMonthController::class, 'salaries'])
        ->name('salaryMonths.salaries');


    // Send Salary Email to One Employee
    Route::post(
        '/salaryMonths/{monthID}/employees/{employeeID}/send-email',
        [SalaryMonthController::class, 'sendEmployeeSalaryEmail']
    )->name('salaryMonths.sendEmployeeSalaryEmail');


    // Send Salary Emails to All Employees
    Route::post(
        '/salaryMonths/{monthID}/send-all-emails',
        [SalaryMonthController::class, 'sendAllSalaryEmails']
    )->name('salaryMonths.sendAllSalaryEmails');


    // Export Monthly Salaries to Excel
    Route::get('/salaryMonths/{id}/export', function ($id) {

        return Excel::download(
            new MonthlySalariesExport($id),
            'Monthly-Salaries-' . $id . '.xlsx'
        );

    })->name('salaryMonths.export');

});


// Salary Editor Routes
Route::middleware('SalaryEditorRole')->group(function () {

    // Display Employee Search
    Route::get('/salaryEditor', [SalaryEditorController::class, 'index'])
        ->name('salaryEditor.index');

    // Save Employee Salaries
    Route::post('/salaryEditor', [SalaryEditorController::class, 'store'])
        ->name('salaryEditor.store');

});
