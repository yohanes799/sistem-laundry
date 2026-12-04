
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| LOGIN DAN LOGOUT
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| SEMUA ROUTE YANG MEMBUTUHKAN LOGIN
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD - ADMIN DAN KASIR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,kasir')->group(function () {

        Route::get('/', function () {
            return redirect()->route('dashboard');
        });

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

    });


    /*
    |--------------------------------------------------------------------------
    | DATA PELANGGAN - ADMIN DAN KASIR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,kasir')->group(function () {

        Route::get('/customers', [CustomerController::class, 'index'])
            ->name('customers.index');

        Route::get('/customers/create', [CustomerController::class, 'create'])
            ->name('customers.create');

        Route::post('/customers', [CustomerController::class, 'store'])
            ->name('customers.store');

        Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])
            ->name('customers.edit');

        Route::put('/customers/{customer}', [CustomerController::class, 'update'])
            ->name('customers.update');

        Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])
            ->name('customers.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | DATA LAYANAN - ADMIN SAJA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {
        // Manajemen Pengguna
        Route::resource('users', UserController::class)
            ->except(['show']);
        
        Route::get('/services', [ServiceController::class, 'index'])
            ->name('services.index');

        Route::get('/services/create', [ServiceController::class, 'create'])
            ->name('services.create');

        Route::post('/services', [ServiceController::class, 'store'])
            ->name('services.store');

        Route::get('/services/{service}/edit', [ServiceController::class, 'edit'])
            ->name('services.edit');

        Route::put('/services/{service}', [ServiceController::class, 'update'])
            ->name('services.update');

        Route::delete('/services/{service}', [ServiceController::class, 'destroy'])
            ->name('services.destroy');

    });


    /*
    |--------------------------------------------------------------------------
    | TRANSAKSI LAUNDRY - ADMIN DAN KASIR
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin,kasir')->group(function () {

        Route::get('/orders', [OrderController::class, 'index'])
            ->name('orders.index');

        Route::get('/orders/create', [OrderController::class, 'create'])
            ->name('orders.create');

        Route::post('/orders', [OrderController::class, 'store'])
            ->name('orders.store');

        Route::get('/orders/{order}', [OrderController::class, 'show'])
            ->name('orders.show');

        Route::put('/orders/{order}/status', [OrderController::class, 'updateStatus'])
            ->name('orders.updateStatus');

        Route::put('/orders/{order}/payment-status', [OrderController::class, 'updatePaymentStatus'])
            ->name('orders.updatePaymentStatus');
        
        Route::get('/payments', [OrderController::class, 'payments'])
            ->name('payments.index');

        Route::get('/transactions', [OrderController::class, 'transactions'])
            ->name('transactions.index');

    });


    /*
    |--------------------------------------------------------------------------
    | LAPORAN TRANSAKSI - ADMIN SAJA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/print', [ReportController::class, 'print'])
            ->name('reports.print');

    });


    /*
    |--------------------------------------------------------------------------
    | LAPORAN KEUANGAN - ADMIN SAJA
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')->group(function () {

        Route::get('/finances', [FinanceController::class, 'index'])
            ->name('finances.index');

        Route::get('/finances/print', [FinanceController::class, 'print'])
            ->name('finances.print');

    });

});
