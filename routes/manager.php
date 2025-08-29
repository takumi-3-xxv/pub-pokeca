<?php

use App\Http\Controllers\Manager\ManagerModeController;
use App\Http\Controllers\Manager\EditCardController;
use App\Http\Controllers\Manager\MemberController;
use Illuminate\Support\Facades\Route;

$base_path = env('BASE_PATH');

// edit_***権限不要
Route::middleware(['auth', 'manager'])->group(function () use($base_path) {

    Route::get ('/manager/manager_mode/store',       [ManagerModeController::class, 'store'])->name('manager.mode.store');

    Route::post('/manager/edit_card/store',          [EditCardController::class, 'store'])->name('manager.edit_card.store');

    // 新規ユーザー登録
    Route::get ('/manager/member/index',             [MemberController::class, 'index'])->name('manager.member.index');
    Route::get ('/manager/member/create',            [MemberController::class, 'create'])->name('manager.member.create');
    Route::post ('/manager/member/create',           [MemberController::class, 'create']);
    Route::post('/manager/member/store',             [MemberController::class, 'store'])->name('manager.member.store');
    Route::post('/manager/member/store_key',         [MemberController::class, 'store_key'])->name('manager.member.store_key');

    Route::get ('/manager/member2/index',             [MemberController::class, 'index2'])->name('manager.member2.index');
    Route::post('/manager/member2/store',            [MemberController::class, 'store2'])->name('manager.member2.store');
    Route::get ('/manager/member2/create',            [MemberController::class, 'create2'])->name('manager.member2.create');
    Route::post ('/manager/member2/create',            [MemberController::class, 'create2']);
    


});
