
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\BudgetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    // Transactions
    Route::get(
        '/transactions',
        [TransactionController::class, 'index']
    )->name('transactions.index');

    Route::get(
        '/transactions/create',
        [TransactionController::class, 'create']
    )->name('transactions.create');

    Route::post(
        '/transactions',
        [TransactionController::class, 'store']
    )->name('transactions.store');

    Route::put(
        '/transactions/{transaction}',
        [TransactionController::class, 'update']
    )->name('transactions.update');

    Route::delete(
        '/transactions/{transaction}',
        [TransactionController::class, 'destroy']
    )->name('transactions.destroy');

    // Categories
    Route::get(
        '/categories',
        [CategoryController::class, 'index']
    )->name('categories.index');

    Route::post(
        '/categories',
        [CategoryController::class, 'store']
    )->name('categories.store');

    Route::put(
        '/categories/{category}',
        [CategoryController::class, 'update']
    )->name('categories.update');

    Route::delete(
        '/categories/{category}',
        [CategoryController::class, 'destroy']
    )->name('categories.destroy');

    // Reports
    Route::get(
        '/reports',
        [ReportController::class, 'index']
    )->name('reports.index');

    Route::get(
        '/reports/export',
        [ReportController::class, 'export']
    )->name('reports.export');

    Route::get(
        '/reports/print',
        [ReportController::class, 'print']
    )->name('reports.print');

    // Budgets
    Route::get(
        '/budgets',
        [BudgetController::class, 'index']
    )->name('budgets.index');

    Route::post(
        '/budgets',
        [BudgetController::class, 'store']
    )->name('budgets.store');

    Route::put(
        '/budgets/{budget}',
        [BudgetController::class, 'update']
    )->name('budgets.update');

    Route::delete(
        '/budgets/{budget}',
        [BudgetController::class, 'destroy']
    )->name('budgets.destroy');

    // Profile
    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});

require __DIR__.'/auth.php';
