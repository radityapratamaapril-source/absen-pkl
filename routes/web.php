<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\ParticipantPortalController;
use App\Http\Controllers\Web\PortalFlowController;
use App\Http\Controllers\Web\ProfileController;
use Illuminate\Support\Facades\Route;

// Alur pembuka: Loading Screen -> Petunjuk / About -> Form Masuk / Daftar Akun
Route::get('/', [PortalFlowController::class, 'loading'])->name('loading');
Route::get('/petunjuk', [PortalFlowController::class, 'guide'])->name('guide');
Route::get('/masuk', [PortalFlowController::class, 'showEntry'])->name('entry');
Route::post('/masuk', [PortalFlowController::class, 'enterAsParticipant'])->name('entry.submit');
Route::get('/daftar', [PortalFlowController::class, 'showRegister'])->name('register');
Route::post('/daftar', [PortalFlowController::class, 'registerParticipant'])->name('register.submit');
Route::post('/mode-pkl', [PortalFlowController::class, 'switchToPkl'])->name('switch.pkl');

// Menu bersama semua role: Profil (foto dari device, About, FAQ, Rating, Saran Developer)
Route::get('/profil', [ProfileController::class, 'index'])->name('profile.index');
Route::post('/profil/foto', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
Route::post('/profil/feedback', [ProfileController::class, 'storeFeedback'])->name('profile.feedback');
Route::get('/about', [ProfileController::class, 'about'])->name('about');
Route::get('/faq', [ProfileController::class, 'faq'])->name('faq');

// Menu Peserta PKL
Route::prefix('pkl')->name('pkl.')->group(function () {
    Route::get('/dashboard', [ParticipantPortalController::class, 'dashboard'])->name('dashboard');
    Route::post('/absen/masuk', [ParticipantPortalController::class, 'checkIn'])->name('check_in');
    Route::post('/absen/pulang', [ParticipantPortalController::class, 'checkOut'])->name('check_out');
    Route::post('/izin', [ParticipantPortalController::class, 'submitLeave'])->name('leave.store');
    Route::get('/detail-absensi', [ParticipantPortalController::class, 'detail'])->name('detail');
    Route::get('/detail-absensi/pdf', [ParticipantPortalController::class, 'exportPdf'])->name('detail.pdf');
    Route::get('/pengingat-absen', [ParticipantPortalController::class, 'reminderStatus'])->name('reminder.status');
});

// Menu Admin (tetap melewati verifikasi kredensial Admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/verifikasi', [AdminController::class, 'showReAuth'])->name('reauth');
    Route::post('/verifikasi', [AdminController::class, 'reAuth'])->name('reauth.submit');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/ringkasan-kehadiran', [AdminController::class, 'liveSummary'])->name('live_summary');
    Route::get('/detail-absensi', [AdminController::class, 'detailAttendance'])->name('detail_attendance');
    Route::get('/daftar-pkl', [AdminController::class, 'participants'])->name('participants');
    Route::post('/daftar-pkl/import', [AdminController::class, 'importParticipants'])->name('participants.import');
    Route::get('/daftar-absensi', [AdminController::class, 'fullAttendance'])->name('full_attendance');
    Route::get('/profil', [AdminController::class, 'profile'])->name('profile');
    Route::post('/profil/foto', [AdminController::class, 'updateAdminPhoto'])->name('profile.photo');
    Route::prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

});