<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\RankingController;
//use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReadingPlanController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| 公開ルート（未ログインでもアクセス可能）
|--------------------------------------------------------------------------
*/

// 書籍一覧・トップページ [cite: 90]
Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/books', [BookController::class, 'index']);

// 書籍詳細 [cite: 91]
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');

// ランキング [cite: 98]
Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');


/*
|--------------------------------------------------------------------------
| 認証必須ルート（ログインユーザーのみアクセス可能）
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // --- 書籍関連 (CRUD) --- [cite: 4, 92, 93]
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    // --- レビュー関連 --- [cite: 4, 96]
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews/{review}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::put('/reviews/{review}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // --- お気に入り & いいね機能 --- [cite: 4, 97]
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
    Route::post('/books/{book}/favorite', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/books/{book}/favorite', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
    
    Route::post('/reviews/{review}/like', [LikeController::class, 'store'])->name('likes.store');
    Route::delete('/reviews/{review}/like', [LikeController::class, 'destroy'])->name('likes.destroy');

    // --- ジャンル管理 (CRUD) --- [cite: 4, 93, 94, 95, 96]
    Route::get('/genres', [GenreController::class, 'index'])->name('genres.index');
    Route::get('/genres/create', [GenreController::class, 'create'])->name('genres.create');
    Route::post('/genres', [GenreController::class, 'store'])->name('genres.store');
    Route::get('/genres/{genre}', [GenreController::class, 'show'])->name('genres.show');
    Route::get('/genres/{genre}/edit', [GenreController::class, 'edit'])->name('genres.edit');
    Route::put('/genres/{genre}', [GenreController::class, 'update'])->name('genres.update');
    Route::delete('/genres/{genre}', [GenreController::class, 'destroy'])->name('genres.destroy');

    /*
    |--------------------------------------------------------------------------
    | ★ 応用機能で追加するルート（フェーズ2）
    |--------------------------------------------------------------------------
    */
    // マイ読書レポート [cite: 103]
    //Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    // 読書計画管理 [cite: 104, 105, 106]
    Route::get('/reading-plans', [ReadingPlanController::class, 'index'])->name('reading-plans.index');
    Route::get('/reading-plans/create', [ReadingPlanController::class, 'create'])->name('reading-plans.create');
    Route::post('/reading-plans', [ReadingPlanController::class, 'store'])->name('reading-plans.store');
    Route::get('/reading-plans/{plan}/edit', [ReadingPlanController::class, 'edit'])->name('reading-plans.edit');
    Route::put('/reading-plans/{plan}', [ReadingPlanController::class, 'update'])->name('reading-plans.update');
    Route::delete('/reading-plans/{plan}', [ReadingPlanController::class, 'destroy'])->name('reading-plans.destroy');

    // 通知機能 [cite: 109]
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Laravel Breeze / Fortify などの認証用ルートを読み込み [cite: 36, 99, 100]
//require __DIR__.'/auth.php';