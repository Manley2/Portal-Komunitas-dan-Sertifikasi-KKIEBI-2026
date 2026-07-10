<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminCalendarController;
use App\Http\Controllers\AdminLecturerController;
use App\Http\Controllers\AdminRegistrationFlowController;
use App\Http\Controllers\AdminSertifikasiFormController;
use App\Http\Controllers\LombaRegistrationController;
use App\Http\Controllers\SertifikasiRegistrationController;
use Illuminate\Support\Facades\Route;

// -----------------------------------------------------------------------------
// Admin dashboard routes (guard: auth:admin)
// -----------------------------------------------------------------------------
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/calendar', [AdminCalendarController::class, 'index'])->name('admin.calendar');

    Route::get('/admin/lomba', [LombaRegistrationController::class, 'index'])->name('admin.lomba');
    Route::get('/admin/lomba/download', [LombaRegistrationController::class, 'downloadAdminRegistrations'])->name('admin.lomba.download');
    Route::delete('/admin/lomba', [LombaRegistrationController::class, 'destroy'])->name('admin.lomba.destroy');

    Route::get('/admin/sertifikasi', [SertifikasiRegistrationController::class, 'index'])->name('admin.sertifikasi');
    Route::get('/admin/sertifikasi/poster/{sertifikasiRegistration}', [SertifikasiRegistrationController::class, 'showPoster'])
        ->name('admin.sertifikasi.poster');
    Route::get('/admin/sertifikasi/poster-file/{sertifikasiRegistration}', [SertifikasiRegistrationController::class, 'showPosterFile'])
        ->name('admin.sertifikasi.poster.file');
        
    Route::get('/admin/sertifikasi/download', [SertifikasiRegistrationController::class, 'downloadAdminRegistrations'])->name('admin.sertifikasi.download');
    Route::delete('/admin/sertifikasi', [SertifikasiRegistrationController::class, 'destroy'])->name('admin.sertifikasi.destroy');

    Route::get('/admin/dosen/create', [AdminLecturerController::class, 'create'])->name('admin.dosen.create');
    Route::post('/admin/dosen', [AdminLecturerController::class, 'store'])->name('admin.dosen.store');

    Route::get('/admin/form-sertifikasi', [AdminSertifikasiFormController::class, 'index'])->name('admin.form_sertifikasi');
    Route::put('/admin/form-sertifikasi', [AdminSertifikasiFormController::class, 'update'])->name('admin.form_sertifikasi.update');

    Route::get('/admin/form-lomba', [\App\Http\Controllers\AdminLombaFormController::class, 'index'])->name('admin.form_lomba');
    Route::put('/admin/form-lomba', [\App\Http\Controllers\AdminLombaFormController::class, 'update'])->name('admin.form_lomba.update');


    Route::post('/admin/alur/settings', [AdminRegistrationFlowController::class, 'updateSettings'])->name('admin.alur.settings');
    Route::get('/admin/alur', [AdminRegistrationFlowController::class, 'index'])->name('admin.alur');
    Route::post('/admin/alur', [AdminRegistrationFlowController::class, 'store'])->name('admin.alur.store');
    Route::put('/admin/alur/{registrationFlow}', [AdminRegistrationFlowController::class, 'update'])->name('admin.alur.update');
    Route::delete('/admin/alur/{registrationFlow}', [AdminRegistrationFlowController::class, 'destroy'])->name('admin.alur.destroy');
});
