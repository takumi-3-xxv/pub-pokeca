<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

$base_path = env('BASE_PATH');

Route::middleware('guest')->group(function () use($base_path) {
    Route::get($base_path.'/register', [RegisteredUserController::class, 'create'])
                ->name('register');

    Route::post($base_path.'/register_otpwd', [RegisteredUserController::class, 'store_otpwd'])
                ->name('register.otpwd');

    Route::get($base_path.'/register_otpwd', [RegisteredUserController::class, 'store_otpwd_get']);

    Route::post($base_path.'/register_store', [RegisteredUserController::class, 'store'])
                ->name("register.store");

    Route::get($base_path.'/login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');

    Route::post($base_path.'/login', [AuthenticatedSessionController::class, 'store']);

    Route::get($base_path.'/forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request');

    Route::post($base_path.'/reset-password_otpwd', [PasswordResetLinkController::class, 'store_otpwd'])
                ->name('password.otpwd');

    Route::get($base_path.'/reset-password_otpwd', [PasswordResetLinkController::class, 'store_otpwd_get']);
});

Route::middleware('auth')->group(function () use($base_path) {
    Route::post($base_path.'/register_update', [RegisteredUserController::class, 'store'])
                ->name("register.update");

    Route::get($base_path.'/confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

    Route::post($base_path.'/confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post($base_path.'/logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
    Route::get($base_path.'/logout', [AuthenticatedSessionController::class, 'destroy']);
});
