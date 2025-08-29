<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\ManagerController;
use App\Http\Controllers\Admin\ChangeRSAKeyController;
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


// admin
Route::middleware(['auth', 'admin'])->group(function () {

    $base_path = env('BASE_PATH');
    // manager
    Route::get($base_path.'/admin/manager_index', [ManagerController::class, 'index'])->name('admin.manager.index');
    Route::get($base_path.'/admin/manager_create', [ManagerController::class, 'create'])->name('admin.manager.create');
    Route::post($base_path.'/admin/manager_create', [ManagerController::class, 'create']);
    Route::post($base_path.'/admin/manager_store', [ManagerController::class, 'store'])->name('admin.manager.store');

    // admin
    Route::get($base_path.'/admin/admin_index', [AdminController::class, 'index'])->name('admin.admin.index');
    Route::get($base_path.'/admin/admin_create', [AdminController::class, 'create'])->name('admin.admin.create');
    Route::post($base_path.'/admin/admin_create', [AdminController::class, 'create']);
    Route::post($base_path.'/admin/admin_store', [AdminController::class, 'store'])->name('admin.admin.store');

    // RSA key
    Route::get($base_path.'/admin/change_key', [ChangeRSAKeyController::class, 'create'])->name('admin.change_key.create');
    Route::post($base_path.'/admin/change_key_confirm', [ChangeRSAKeyController::class, 'confirm'])->name('admin.change_key.confirm');
    Route::post($base_path.'/admin/change_key_store', [ChangeRSAKeyController::class, 'store'])->name('admin.change_key.store');

});
