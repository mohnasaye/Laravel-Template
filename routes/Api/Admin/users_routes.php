<?php

use App\Http\Controllers\Admin\Users\UsersController;
use Illuminate\Support\Facades\Route;

Route::prefix('users')->group(function () {
    Route::get('/', [UsersController::class, 'index'])->middleware('permission:Index Users');
    Route::get('{user}', [UsersController::class, 'show'])->middleware('permission:Details Users');
});
