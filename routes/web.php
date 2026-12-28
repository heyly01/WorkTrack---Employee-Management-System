
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

//home route
Route::get('/', function () {
    return view('home');
})->name('home');

//login routes
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

//auth routes
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    //admin, HR, User - readonly 
    Route::middleware('role:admin,hr,viewer')->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/departments', [DepartmentController::class, 'index'])
            ->name('departments.index');

        Route::get('/employees', [EmployeeController::class, 'index'])
            ->name('employees.index');
    });

    //admin & HR - CRUD
    Route::middleware('role:admin,hr')->group(function () {

        //department routes
        Route::get('/departments/create', [DepartmentController::class, 'create'])
            ->name('departments.create');

        Route::post('/departments', [DepartmentController::class, 'store'])
            ->name('departments.store');

        Route::get('/departments/{id}/edit', [DepartmentController::class, 'edit'])
            ->name('departments.edit');

        Route::put('/departments/{id}', [DepartmentController::class, 'update'])
            ->name('departments.update');

        Route::delete('/departments/{id}', [DepartmentController::class, 'destroy'])
            ->name('departments.destroy');

        Route::patch('/departments/{id}/toggle-status', [DepartmentController::class, 'toggleStatus'])
            ->name('departments.toggleStatus');

        //employee routes
        Route::get('/employees/trash', [EmployeeController::class, 'trash'])
            ->name('employees.trash');

        Route::get('/employees/create', [EmployeeController::class, 'create'])
            ->name('employees.create');

        Route::post('/employees', [EmployeeController::class, 'store'])
            ->name('employees.store');

        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])
            ->name('employees.edit');

        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])
            ->name('employees.update');

        Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])
            ->name('employees.destroy');

        Route::patch('/employees/{id}/restore', [EmployeeController::class, 'restore'])
            ->name('employees.restore');

        Route::patch('/employees/{id}/toggle-status', [EmployeeController::class, 'toggleStatus'])
            ->name('employees.toggleStatus');
    });


    //admin only - permanent delete
    Route::middleware('role:admin')->group(function () {

        Route::delete('/employees/{id}/force-delete', [EmployeeController::class, 'forceDelete'])
            ->name('employees.forceDelete');
    });

    //admin, HR, User show
    Route::middleware('role:admin,hr,viewer')->group(function () {

        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])
            ->name('employees.show');
    });
});
