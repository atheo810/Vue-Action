<?php

use App\Actions\Auth\EmailVerificationNotificationPost;
use App\Actions\Auth\EmailVerificationPrompt;
use App\Actions\Auth\LoginPost;
use App\Actions\Auth\Logout;
use App\Actions\Auth\PasswordUpdate;
use App\Actions\Auth\RegisterPost;
use App\Actions\Auth\ResetPasswordPost;
use App\Actions\Auth\ShowConfirmablePassword;
use App\Actions\Auth\ShowConfirmablePasswordPost;
use App\Actions\Auth\ShowLogin;
use App\Actions\Auth\ShowNewPassword;
use App\Actions\Auth\ShowPasswordResetLink;
use App\Actions\Auth\ShowPasswordResetLinkPost;
use App\Actions\Auth\ShowRegister;
use App\Actions\Auth\ShowVerifyEmail;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\PasswordController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', ShowRegister::class)
        ->name('register');

    Route::post('register', RegisterPost::class);

    Route::get('login', ShowLogin::class)
        ->name('login');

    Route::post('login', LoginPost::class);

    Route::get('forgot-password', ShowPasswordResetLink::class)
        ->name('password.request');

    Route::post('forgot-password', ShowPasswordResetLinkPost::class)
        ->name('password.email');

    Route::get('reset-password/{token}', ShowNewPassword::class)
        ->name('password.reset');

    Route::post('reset-password', ResetPasswordPost::class)
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPrompt::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', ShowVerifyEmail::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', EmailVerificationNotificationPost::class)
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', ShowConfirmablePassword::class)
        ->name('password.confirm');

    Route::post('confirm-password', ShowConfirmablePasswordPost::class);

    Route::put('password', PasswordUpdate::class)->name('password.update');

    Route::post('logout', Logout::class)
        ->name('logout');
});
