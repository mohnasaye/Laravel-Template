<?php

use App\Http\Controllers\Api\Auth\EmailController;
use Illuminate\Support\Facades\Route;

Route::prefix('verify-email')->middleware('auth:api')->group(function () {
    Route::get('/send', [EmailController::class, 'send'])->name('password.request');
    Route::get('/verify', [EmailController::class, 'verify'])->name('verification.verify');
});
