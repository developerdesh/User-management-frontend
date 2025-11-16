<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes (Auth)
Route::get('/', [UserController::class, 'showAuth'])->name('auth');
Route::post('login', [UserController::class, 'login'])->name('login');
Route::post('register', [UserController::class, 'register'])->name('register');


// Routes requiring API token in session
Route::middleware('auth_api')->group(function () {
    Route::post('logout', [UserController::class, 'logout'])->name('logout');
    
    // Dashboard (Accessible by all roles)
    Route::get('dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    
    // Admin-only routes
    Route::middleware('role_check:admin')->group(function () {
        
        // ADMIN USERS CRUD - Using Route::controller for cleaner grouping and definition
        Route::controller(UserController::class)->group(function () {
            // R: List users (Custom Index)
            Route::get('admin/users', 'adminIndex')->name('admin.users.index');
            
            // C: Create Form
            Route::get('admin/users/create', 'create')->name('admin.users.create'); 
            
            // C: Store Action
            Route::post('admin/users', 'store')->name('admin.users.store'); 
            
            // U: Edit Form
            Route::get('admin/users/{id}/edit', 'edit')->name('admin.users.edit'); 
            
            // U: Update Action
            Route::put('admin/users/{id}', 'update')->name('admin.users.update'); 
            
            // D: Delete Action
            Route::delete('admin/users/{id}', 'destroy')->name('admin.users.destroy'); 
        });
    });
});