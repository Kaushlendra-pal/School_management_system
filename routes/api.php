<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\FinanceReportController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\IncomeController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\PayrollController;
use App\Http\Controllers\Api\DashboardController;



// LOGIN API

Route::post('/login', [AuthController::class, 'login']);


// PROTECTED ROUTES

Route::middleware('auth:sanctum')->group(function(){

    // LOGOUT API

    Route::post('/logout', [AuthController::class, 'logout']);

});

Route::get('/total-collection',[IncomeController::class, 'totalCollection']);

Route::post('/add-income', [IncomeController::class, 'store']);

Route::get('/income-list', [IncomeController::class, 'index']);

Route::post('/add-expense', [ExpenseController::class, 'store']);

Route::get('/total-expense',[ExpenseController::class, 'totalExpense']);
Route::get('/expense-list', [ExpenseController::class, 'index']);

Route::get('/total-payroll',[PayrollController::class, 'totalPayroll']);
Route::get('/payrolls', [PayrollController::class, 'index']);
Route::post('/payrolls', [PayrollController::class, 'store']);



Route::get('/income-pdf', [IncomeController::class, 'downloadPDF']);

Route::get('/income-excel', [IncomeController::class, 'downloadExcel']);

Route::get('/expense-pdf',[ExpenseController::class, 'downloadPDF']);

Route::get('/expense-excel',[ExpenseController::class, 'downloadExcel']);



Route::get('/finance-report-pdf',[FinanceReportController::class, 'downloadPDF']);

Route::get('/finance-report-excel',[FinanceReportController::class, 'downloadExcel']);

Route::get('/payroll-pdf',[PayrollController::class, 'downloadPDF']);

Route::get('/payroll-excel',[PayrollController::class, 'downloadExcel']);


Route::get(
    '/dashboard-data',
    [DashboardController::class, 'dashboardData']
);