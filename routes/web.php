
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
use Illuminate\Support\Facades\Route;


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

});


// Salary Editor Routes
Route::middleware('SalaryEditorRole')->group(function () {

    // Redirect old URL to Salary Months page
    Route::get('/salaryEditor', function () {
        return redirect()->route('salaryEditor.months');
    });

    // Display Open Salary Months
    Route::get('/salaryEditor/months', [SalaryEditorController::class, 'months'])
        ->name('salaryEditor.months');

    // Display Employees for Selected Salary Month
    Route::get('/salaryEditor/{salaryMonth}/employees', [SalaryEditorController::class, 'index'])
        ->name('salaryEditor.index');

    // Save Employee Salaries
    Route::post('/salaryEditor', [SalaryEditorController::class, 'store'])
        ->name('salaryEditor.store');

});
