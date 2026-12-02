<?php

use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\TwoFactorAuthenticationController;
use Illuminate\Support\Facades\Route;
use Melbedran\Multira\Facades\Multira;

Multira::routes(function () {

    Route::group([
        'prefix' => 'teacher',
        'as' => 'teacher.',
        'middleware' => ['auth:teacher']
    ], function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/2fa', [TwoFactorAuthenticationController::class, 'index'])->name('two-factor-auth.index');
    });
});
