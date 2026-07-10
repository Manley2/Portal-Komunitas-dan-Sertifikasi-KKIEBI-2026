<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\LombaRegistrationController;
use App\Http\Controllers\PortalLandingController;
use App\Http\Controllers\SertifikasiRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('portal.lomba');
});

Route::get('/komunitas-mahasiswa', [PortalLandingController::class, 'lomba'])->name('portal.lomba');
Route::get('/pengajuan-sertifikasi', [PortalLandingController::class, 'sertifikasi'])->name('portal.sertifikasi');

Route::get('/pendaftaran-komunitas', [LombaRegistrationController::class, 'create'])->name('pendaftaran.lomba');
Route::post('/pendaftaran-komunitas', [LombaRegistrationController::class, 'store'])->name('pendaftaran.lomba.store');

Route::get('/pendaftaran-sertifikasi', [SertifikasiRegistrationController::class, 'create'])->name('pendaftaran.sertifikasi');
Route::post('/pendaftaran-sertifikasi', [SertifikasiRegistrationController::class, 'store'])->name('pendaftaran.sertifikasi.store');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::get('/login/admin', [LoginController::class, 'show'])->name('login.admin');
Route::get('/login/dosen', [LoginController::class, 'show'])->name('login.dosen');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

require __DIR__.'/admin.php';
require __DIR__.'/lecturer.php';