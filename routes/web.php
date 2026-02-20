<?php

use App\Http\Controllers\Admin\AdvertisementApprovalController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\UserApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Owner\AdvertisementController;
use App\Http\Controllers\Owner\NotificationController;
use App\Http\Controllers\Owner\PackagePurchaseController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerController::class, 'home'])->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::middleware(['auth', 'approved', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    Route::get('/register-requests', [UserApprovalController::class, 'index'])->name('users.requests');
    Route::post('/register-requests/{user}/approve', [UserApprovalController::class, 'approve'])->name('users.approve');
    Route::post('/register-requests/{user}/reject', [UserApprovalController::class, 'reject'])->name('users.reject');

    Route::resource('packages', PackageController::class)->except('show');

    Route::get('/advertisements/pending', [AdvertisementApprovalController::class, 'index'])->name('advertisements.pending');
    Route::post('/advertisements/{advertisement}/approve', [AdvertisementApprovalController::class, 'approve'])->name('advertisements.approve');
    Route::post('/advertisements/{advertisement}/reject', [AdvertisementApprovalController::class, 'reject'])->name('advertisements.reject');
});

Route::middleware(['auth', 'approved', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'owner'])->name('dashboard');

    Route::get('/active-packages', [PackagePurchaseController::class, 'activePackages'])->name('packages.active');
    Route::post('/active-packages/{package}/buy', [PackagePurchaseController::class, 'buy'])->name('packages.buy');
    Route::get('/purchases', [PackagePurchaseController::class, 'purchases'])->name('purchases.index');

    Route::get('/advertisements', [AdvertisementController::class, 'index'])->name('advertisements.index');
    Route::get('/purchases/{purchase}/advertisements/create', [AdvertisementController::class, 'create'])->name('advertisements.create');
    Route::post('/purchases/{purchase}/advertisements', [AdvertisementController::class, 'store'])->name('advertisements.store');
    Route::delete('/advertisements/{advertisement}', [AdvertisementController::class, 'destroy'])->name('advertisements.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/advertisements/{advertisement}/submissions', [NotificationController::class, 'submissions'])->name('submissions.index');
});

Route::middleware(['auth', 'approved', 'role:customer'])->group(function () {
    Route::get('/customer/home', [CustomerController::class, 'home'])->name('customer.home');
    Route::get('/advertisements/{advertisement}', [CustomerController::class, 'show'])->name('customer.advertisements.show');
    Route::post('/advertisements/{advertisement}/submit', [CustomerController::class, 'submit'])->name('customer.advertisements.submit');
});

