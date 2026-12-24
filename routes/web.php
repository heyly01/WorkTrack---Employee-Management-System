<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});


Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::patch(
        '/departments/{id}/toggle-status',
        [DepartmentController::class, 'toggleStatus']
    )->name('departments.toggleStatus');

    Route::get('/employees/trash', [EmployeeController::class, 'trash'])->name('employees.trash');

    Route::patch('/employees/{id}/restore', [EmployeeController::class, 'restore'])->name('employees.restore');

    Route::delete('/employees/{id}/force-delete', [EmployeeController::class, 'forceDelete'])->name('employees.forceDelete');

    Route::patch(
        '/employees/{id}/toggle-status',
        [EmployeeController::class, 'toggleStatus']
    )->name('employees.toggleStatus');



    Route::resource('departments', DepartmentController::class);
    Route::resource('employees', EmployeeController::class);
});
