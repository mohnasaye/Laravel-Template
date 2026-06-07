<?php

use App\Http\Controllers\Admin\Role\RoleController;
use Illuminate\Support\Facades\Route;

Route::prefix('roles')->group(callback: function () {
    Route::get('/', [RoleController::class, 'index'])->middleware('permission:Index Roles');
    Route::post('/add', [RoleController::class, 'store'])->middleware('permission:Add Roles');
    Route::prefix('{role}')->group(function () {
        Route::get('/', [RoleController::class, 'show'])->middleware('permission:Details Roles');
        Route::post('/edit', [RoleController::class, 'update'])->middleware('permission:Edit Roles');
        Route::post('/delete', [RoleController::class, 'delete'])->middleware('permission:Delete Roles');
        Route::prefix('permissions')->group(function () {
            Route::prefix('{permission}')->group(function () {
                Route::post('add', [RoleController::class, 'addPermission'])->middleware('permission:Add Roles Permissions');
                Route::post('delete', [RoleController::class, 'deletePermission'])->middleware('permission:Delete Roles Permissions');
            });
        });
    });
});
