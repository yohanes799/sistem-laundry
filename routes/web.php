
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FinanceController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('customers', CustomerController::class)
    ->except(['show']);

Route::resource('services', ServiceController::class)
    ->except(['show']);

Route::get('/orders/create', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders', [OrderController::class, 'store'])
    ->name('orders.store');

Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders.index');

Route::get('/orders/{order}', [OrderController::class, 'show'])
    ->name('orders.show');

Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
    ->name('orders.updateStatus');
Route::put('/orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])
    ->name('orders.updatePaymentStatus');
// Laporan Transaksi
Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
Route::get('/reports/print', [ReportController::class, 'print'])
    ->name('reports.print');
Route::get('/finances', [FinanceController::class, 'index'])
    ->name('finances.index');
Route::get('/finances/print', [FinanceController::class, 'print'])
    ->name('finances.print');