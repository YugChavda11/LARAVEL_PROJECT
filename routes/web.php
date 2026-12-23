<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\NetworkDeviceController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Guest only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login',  [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated Application Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Root → Dashboard
    Route::get('/', fn() => redirect()->route('dashboard'));

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Network Devices (full resource including show)
    Route::resource('network-devices', NetworkDeviceController::class);

    // Categories (full resource)
    Route::resource('categories', CategoryController::class);

    // Maintenance Records (full resource)
    Route::resource('maintenance', MaintenanceController::class);

    // Reports & CSV Export
    Route::get('/reports',                    [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/devices',            [ReportController::class, 'devices'])->name('reports.devices');
    Route::get('/reports/devices/export',     [ReportController::class, 'exportDevices'])->name('reports.devices.export');
    Route::get('/reports/maintenance',        [ReportController::class, 'maintenance'])->name('reports.maintenance');
    Route::get('/reports/maintenance/export', [ReportController::class, 'exportMaintenance'])->name('reports.maintenance.export');
    Route::get('/reports/categories',         [ReportController::class, 'categories'])->name('reports.categories');
    Route::get('/reports/expenses',           [ReportController::class, 'expenses'])->name('reports.expenses');
    Route::get('/reports/expenses/export',    [ReportController::class, 'exportExpenses'])->name('reports.expenses.export');

});