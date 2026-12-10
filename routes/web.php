<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
// use App\Http\Controllers\PdfController;

Route::get('/', function () {
    return auth()->check() ? redirect('/employees') : redirect()->route('login');
});
Route::view('/report', 'report');

Route::get('/login',[AuthController::class,'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/employees',[EmployeeController::class,'index'])->name('employees.index')->middleware('auth');
Route::get('/employees/upload_file',[EmployeeController::class,'upload_file'])->name('upload_file');

// Route::post('/employees/store_file',[EmployeeController::class,'store_upload_file'])->name('store_file');

Route::get('/employees/{employee:pin}/report',[EmployeeController::class,'report'])->name('employees_report');
Route::post('/employees/{employee:pin}/report',[EmployeeController::class,'report_date'])->name('report_date');
Route::get('/employees/{employee:pin}/salary',[EmployeeController::class,'salary_report'])->name('salary_report');
Route::post('/employees/{employee:pin}/salary',[EmployeeController::class,'add_bouns'])->name('add_bouns');
Route::post('/employees/{employee:pin}/increment', [EmployeeController::class, 'add_increment'])->name('add_increment');

Route::get('/employees/{employee:pin}/report/pdf', [EmployeeController::class, 'exportPdf'])->name('employee_report_pdf');
Route::get('/employees/{employee:pin}/salary_report/pdf',[EmployeeController::class,'exportSalaryPdf'])->name('export_salary_pdf');
Route::get('/employees/{employee:pin}/report_excel',[EmployeeController::class,'exportExcel'])->name('export_excel');
Route::get('employees/{employee:pin}/salary_report_xcl',[EmployeeController::class,'exportSalaryExcel'])->name('salary_report_xcl');

