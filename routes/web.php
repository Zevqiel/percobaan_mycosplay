<?php

use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\SeriesController as AdminSeriesController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Auth\LoginController;
// use App\Http\Controllers\Member\DashboardController as MemberDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ===== Global Login =====
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('dashboardcontrol', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('seriescontrol', AdminSeriesController::class);
    Route::resource('bookingcontrol', AdminBookingController::class);
    Route::get('about', [AdminAboutController::class, 'showAbout'])->name('about');
});

// ===== Admin Routes =====
// Route::prefix('admin')->name('admin.')->middleware('auth', 'role:admin')->group(function () {
//     Route::get('dashboardcontrol', [AdminDashboardController::class, 'index'])->name('dashboard');
//     Route::resource('seriescontrol', AdminSeriesController::class);
//     Route::resource('bookingcontrol', AdminBookingController::class);
// });

// ===== Member Routes =====
// Route::prefix('member')->name('member.')->middleware('auth', 'role:member')->group(function () {
//     Route::get('dashboardcontrol', [MemberDashboardController::class, 'index'])->name('dashboard');
//     // Tambahkan resource lain untuk member jika perlu
// });


// // User
// Route::prefix('user')->name('user.')->group(function () {
//     Route::resource('series', UserSeriesController::class);
// });
