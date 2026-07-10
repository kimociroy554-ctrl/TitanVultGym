<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TrainerController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Semua rute aplikasi web gym kamu didaftarkan di sini.
|
*/

// Halaman utama / Landing Page awal
Route::get('/', function () {
    return view('welcome');
});

// SEMUA ROUTE YANG WAJIB LOGIN (AUTH)
Route::middleware(['auth'])->group(function () {

    // 1. ROUTE DASHBOARD (Mengarah ke Controller agar data Admin & Member sinkron)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 2. ROUTE TRAINERS
    Route::resource('trainers', TrainerController::class);

    // 3. ROUTE MEMBERS
    Route::resource('members', MemberController::class);

    // 4. ROUTE PAKET GYM
    Route::resource('packages', PackageController::class);

    // 5. ROUTE CUSTOM SUBSCRIPTION (Wajib di atas Route::resource agar tidak salah alamat)
    Route::get('/subscriptions/{id}/payment', [SubscriptionController::class, 'payment'])->name('subscriptions.payment');
    Route::post('/subscriptions/{id}/pay', [SubscriptionController::class, 'pay'])->name('subscriptions.pay');

    // 6. ROUTE RESOURCE SUBSCRIPTION
    Route::resource('subscriptions', SubscriptionController::class);

    // 7. ROUTE PROFILE USER (Bawaan Laravel Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Memuat sistem login, register, dan logout bawaan Laravel Breeze
require __DIR__.'/auth.php';