<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'landing'])->name('landing');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class);
    Route::get('/products/{product}/stock-history', [ProductController::class, 'stockHistory'])->name('products.stock-history');
    Route::get('/products/{product}/barcode', [ProductController::class, 'barcode'])->name('products.barcode');

    Route::resource('categories', CategoryController::class)->middleware('role:admin');
    Route::resource('suppliers', SupplierController::class)->middleware('role:admin');
    Route::resource('customers', CustomerController::class)->middleware('role:admin');

    Route::resource('transactions', TransactionController::class);
    Route::post('/transactions/{transaction}/process', [TransactionController::class, 'process'])->name('transactions.process')->middleware('role:admin');
    Route::post('/transactions/{transaction}/cancel', [TransactionController::class, 'cancel'])->name('transactions.cancel');
    Route::get('/transactions/{transaction}/packing-slip', [TransactionController::class, 'printPackingSlip'])->name('transactions.print-packing-slip');
    Route::get('/transactions/{transaction}/grn', [TransactionController::class, 'printGRN'])->name('transactions.print-grn');

    Route::get('/staff/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard')->middleware('role:staff');
    Route::get('/staff/pick-list/{transaction}', [StaffController::class, 'pickList'])->name('staff.pick-list')->middleware('role:staff');

    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock')->middleware('role:admin');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
