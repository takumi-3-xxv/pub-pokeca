<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegistCardController;
use App\Http\Controllers\CardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\CookiePolicyController;
use App\Http\Controllers\PrivacyPolicyController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\XController;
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

$base_path = env('BASE_PATH');

Route::get('/', function () {
    if (Auth::user())
        return redirect(route('top'));
    else
        return view('entrance');
//        return redirect('https://lp.poketentcg.com');
//    return redirect(route('register'));
})->name('root');

// Pythonからのデータ受信
Route::post('/card/post_table',                     [RegistCardController::class, 'post'] )->name('card.post_table');
Route::post('/card/post_img',                       [RegistCardController::class, 'post_img'] )->name('card.post_img');
Route::post('/card/post_prev',                      [RegistCardController::class, 'post_prev'] )->name('card.post_prev');
Route::post('/x/store',                             [XController::class, 'store'] )->name('x.store');

// インフォカートからのデータ受信
Route::post('/subscription/naiefncweyyaanaer89genrgcu34854tn/ic_manage.cgi',          [SubscriptionController::class, 'post'] )->name('subscription.post');

// 完了画面等
Route::get('/user_status_stored',   function () { return view('user_status.stored'); }  )->name('user_status.stored');

// QA,Policy
Route::get('/faq',                                  [QuestionController::class, 'index'] )->name('faq.index');
Route::get('/privacy_policy',                       [CookiePolicyController::class, 'index'] )->name('cookie.index');
Route::get('/cookie_policy',                        [PrivacyPolicyController::class, 'index'] )->name('privacy.index');

Route::get('/shop_map',                             [ShopController::class, 'index'] )->name('shop.index');

Route::middleware(['auth', 'member'])->group(function () use($base_path) {

    // トップページ
    Route::get('/index',                            [CardController::class, 'top'] )->name('top');

    // カード価格表
    Route::get('/card/index',                       [CardController::class, 'index'] )->name('card.index');
    Route::get('/card/detail',                      [CardController::class, 'detail'] )->name('card.detail');

    // カード価格表
    Route::get('/card/index4',                      [CardController::class, 'index4'] )->name('card.index4');
    Route::get('/card/index_free',                  [CardController::class, 'index_free'] )->name('card_free.index');

    // Xポスト
    Route::get('/x/index',                          [XController::class, 'index'] )->name('x.index');

    // お気に入り
    Route::get('/favorites/index',                  [FavoriteController::class, 'index'] )->name('favorites.index');
    Route::post('/favorites/store',                 [FavoriteController::class, 'store'] )->name('favorites.store');
    Route::post('/favorites/store_js',              [FavoriteController::class, 'store_js'] )->name('favorites.store_js');

    // チュートリアルクエスト
    Route::get('/tutorial/index',                   [TutorialController::class, 'index'] )->name('tutorial.index');
    Route::post('/tutorial/status_js',              [TutorialController::class, 'status_js'] )->name('tutorial.status_js');
});

Route::middleware(['auth', 'member2'])->group(function () use($base_path) {
    // カード価格表
    Route::get('/card/index2',                      [CardController::class, 'index2'] )->name('card.index2');
    Route::get('/card/index3',                      [CardController::class, 'index3'] )->name('card.index3');
});

///////////////////////////////////////////////////////////
// 認証ユーザー
///////////////////////////////////////////////////////////
Route::middleware(['auth'])->group(function () use($base_path) {
    // アカウント・プロフィール
    Route::get  ($base_path.'/profile',                [ProfileController::class, 'edit']          )->name('profile.edit');
    Route::patch($base_path.'/profile_update_otpwd',   [ProfileController::class, 'update_otpwd']  )->name('profile.update_otpwd');
    Route::get  ($base_path.'/profile_update_otpwd',   [ProfileController::class, 'update_otpwd']  );
    Route::delete($base_path.'/profile',               [ProfileController::class, 'destroy']       )->name('profile.destroy');
});
///////////////////////////////////////////////////////////

require __DIR__.'/auth.php';
require __DIR__.'/manager.php';
require __DIR__.'/admin.php';
