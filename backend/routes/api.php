<?php

declare(strict_types=1);

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RoleExampleController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')
    ->as('api.v1.')
    ->middleware(['api'])
    ->group(function (): void {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');

        Route::middleware('auth:sanctum')->group(function (): void {
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('/me', [AuthController::class, 'me'])->name('me');
            Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
            Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            Route::middleware('role:admin')->get('/examples/admin', [RoleExampleController::class, 'admin']);
            Route::middleware('role:faculty')->get('/examples/faculty', [RoleExampleController::class, 'faculty']);
            Route::middleware('role:student')->get('/examples/student', [RoleExampleController::class, 'student']);
        });
    });

