<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\BudgetController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Routes xác thực
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes yêu cầu đăng nhập
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('expenses.index');
    });

    // Routes cho Expenses
    Route::resource('expenses', ExpenseController::class);
    Route::get('/expenses/search', [ExpenseController::class, 'search'])->name('expenses.search');
    Route::get('/statistics', [ExpenseController::class, 'statistics'])->name('expenses.statistics');

    // Routes cho Budgets
    Route::resource('budgets', BudgetController::class);

    // API cho cảnh báo ngân sách
    Route::get('/api/budget-alert', [BudgetController::class, 'checkBudgetAlert']);
});
