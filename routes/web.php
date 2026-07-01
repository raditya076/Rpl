<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\HrDashboardController;
use Illuminate\Support\Facades\Route;

// --- Public Routes ---
Route::get('/', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');

// --- Guest Routes (Auth) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// --- Authenticated Routes ---
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Pelamar (Job Seeker) Routes
    Route::middleware('role:pelamar')->group(function () {
        Route::post('/jobs/{id}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
        Route::get('/my-applications', [ApplicationController::class, 'index'])->name('applications.index');
    });

    // HRD (Recruiter) Routes
    Route::middleware('role:hr')->prefix('hr')->group(function () {
        Route::get('/dashboard', [HrDashboardController::class, 'index'])->name('hr.dashboard');
        
        Route::get('/jobs/create', [HrDashboardController::class, 'create'])->name('hr.jobs.create');
        Route::post('/jobs/store', [HrDashboardController::class, 'store'])->name('hr.jobs.store');
        
        Route::get('/jobs/{jobId}/applications', [HrDashboardController::class, 'showApplications'])->name('hr.jobs.applications');
        Route::patch('/applications/{appId}/status', [HrDashboardController::class, 'updateApplicationStatus'])->name('hr.applications.updateStatus');
    });
});
