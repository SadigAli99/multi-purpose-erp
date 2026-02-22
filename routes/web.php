<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


/** Pages starts */
Route::get('/calendar', [DashboardController::class, 'calendar'])->name('calendar');
Route::get('/form', [DashboardController::class, 'form'])->name('form');
Route::get('/icon', [DashboardController::class, 'icon'])->name('icon');
Route::get('/table', [DashboardController::class, 'table'])->name('table');
Route::get('/ui-element', [DashboardController::class, 'ui_element'])->name('ui-element');
/** Pages ends */

Route::middleware('auth')->group(function () {
    /** Dashboard */
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /**  */

    /** Roles starts */
    Route::get('roles/filter', [RoleController::class, 'filter'])->name('roles.filter');
    Route::get('roles/export', [RoleController::class, 'export'])->name('roles.export');
    Route::resource('roles', RoleController::class)->except('create', 'edit');
    Route::get('roles/{id}/get-permissions', [RoleController::class, 'get_permission'])->name('roles.get-permissions');
    Route::put('roles/{id}/assign-permissions', [RoleController::class, 'assign_permissions'])->name('roles.assign-permissions');
    /** Roles ends */

    /** Permissions starts */
    Route::get('permissions/filter', [PermissionController::class, 'filter'])->name('permissions.filter');
    Route::get('permissions/export', [PermissionController::class, 'export'])->name('permissions.export');
    Route::resource('permissions', PermissionController::class)->except('create', 'edit');
    /** Permissions ends */

    /** Users starts */
    Route::get('users/filter', [UserController::class, 'filter'])->name('users.filter');
    Route::get('users/export', [UserController::class, 'export'])->name('users.export');
    Route::resource('users', UserController::class)->except('create', 'edit');
    /** Users ends */
});
