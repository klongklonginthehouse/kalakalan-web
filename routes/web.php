<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\ListingDeleteController;
use App\Http\Controllers\ListingEditController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [ListingController::class, 'index'])->name('listings.index');
Route::view('/how-it-works', 'how-it-works')->name('how-it-works');
Route::view('/about', 'about')->name('about');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Email verification routes (accessible to unverified users).
    // `signed` rejects any URL whose signature was not issued by the app.
    Route::get('/email/verify', [AuthController::class, 'showVerificationNotice'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [AuthController::class, 'verifyEmail'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [AuthController::class, 'resendVerificationEmail'])
        ->middleware('throttle:6,1')
        ->name('verification.send');
});

Route::middleware(['auth', 'verified-or-admin'])->group(function () {
    Route::get('/listings/create', [ListingController::class, 'create'])->name('listings.create');
    Route::post('/listings', [ListingController::class, 'store'])->name('listings.store');
    Route::post('/listings/{listing}/claim', [ListingController::class, 'claim'])->name('listings.claim')->middleware('throttle:claim');
    Route::post('/listings/{listing}/accept', [ListingController::class, 'acceptClaim'])->name('listings.accept');
    Route::post('/listings/{listing}/decline', [ListingController::class, 'declineClaim'])->name('listings.decline');
    Route::post('/listings/{listing}/unclaim', [ListingController::class, 'unclaim'])->name('listings.unclaim');
    Route::post('/listings/{listing}/confirm-pickup', [ListingController::class, 'confirmPickup'])->name('listings.confirm-pickup')->middleware('throttle:claim');
    Route::post('/listings/{listing}/complete', [ListingController::class, 'complete'])->name('listings.complete');
    Route::post('/listings/{listing}/release', [ListingController::class, 'releaseClaim'])->name('listings.release')->middleware('throttle:claim');

    // Owner edit/delete
    Route::get('/listings/{listing}/edit', ListingEditController::class)->name('listings.edit');
    Route::put('/listings/{listing}', [ListingEditController::class, 'update'])->name('listings.update');
    Route::delete('/listings/{listing}', ListingDeleteController::class)->name('listings.destroy');

    // Profile
    Route::get('/profile', ProfileController::class)->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

// Password reset routes (guest)
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
        ->middleware('throttle:6,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->middleware('throttle:6,1')
        ->name('password.update');
});

Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/users/{user}/verify', [AdminController::class, 'verifyUser'])->name('users.verify');
    Route::post('/users/{user}/unverify', [AdminController::class, 'unverifyUser'])->name('users.unverify');
    Route::delete('/listings/{listing}', [AdminController::class, 'destroyListing'])->name('listings.destroy');

    // CSV Exports
    Route::get('/export/listings', [AdminController::class, 'exportListings'])->name('export.listings');
    Route::get('/export/users', [AdminController::class, 'exportUsers'])->name('export.users');
});

// Notification routes — every lookup is scoped to the authenticated user.
Route::middleware('auth')->group(function () {
    Route::post('/notifications/{notification}/read', function (Request $request, string $notification) {
        $request->user()->notifications()->findOrFail($notification)->markAsRead();

        return back();
    })->name('notifications.mark-read');

    Route::post('/notifications/mark-all-read', function (Request $request) {
        $request->user()->unreadNotifications->markAsRead();

        return back();
    })->name('notifications.mark-all-read');
});
