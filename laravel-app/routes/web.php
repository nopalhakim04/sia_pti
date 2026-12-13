<?php

use App\Http\Controllers\Api\StorageController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\LegacyMaterialController;
use App\Http\Controllers\LegacyPageController;
use App\Http\Controllers\StorageImportController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->role === 'mahasiswa'
        ? redirect()->route('student.dashboard')
        : redirect()->route('legacy.home');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/mahasiswa/dashboard', StudentDashboardController::class)
        ->middleware('role:mahasiswa')
        ->name('student.dashboard');
    Route::match(['get', 'post'], '/index.php', LegacyPageController::class)->name('legacy.home');
    Route::get('/frontend/pages/dosen/materi_file.php', [LegacyMaterialController::class, 'download'])
        ->middleware('role:dosen')
        ->name('legacy.material.download');
    Route::post('/backend/api/storage.php', StorageController::class)->name('legacy.storage');
    Route::get('/admin/storage-import', [StorageImportController::class, 'create'])
        ->middleware('role:admin')
        ->name('legacy.storage-import');
    Route::post('/admin/storage-import', [StorageImportController::class, 'store'])
        ->middleware('role:admin')
        ->name('legacy.storage-import.store');

    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::post('/api/storage', StorageController::class)
        ->middleware('role:admin')
        ->name('api.storage');

    Route::get('/admin/dashboard', fn () => view('dashboard'))
        ->middleware('role:admin')
        ->name('admin.dashboard');
});
