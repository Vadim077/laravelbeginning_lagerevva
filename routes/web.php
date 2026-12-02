<?php

use App\Http\Controllers\Admin\CommentModerationController;
use App\Http\Controllers\Admin\PostAdminController;
use App\Http\Controllers\Api\PostApiController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\PostController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

// Публичная часть (для обычных пользователей)
Route::get('/', [FormController::class, 'showForm'])->name('form.show');
Route::post('/submit', [FormController::class, 'submitForm'])->name('form.submit');
Route::get('/submissions', [FormController::class, 'showSubmissions'])->name('submissions.index');

// Блог (публичный просмотр статей и отправка комментариев)
Route::prefix('posts')->name('posts.')->group(function () {
    Route::get('/', [PostController::class, 'index'])->name('index');
    Route::get('/{id}', [PostController::class, 'show'])->name('show');
});
Route::post('/posts/{id}/comments', [CommentController::class, 'store'])->name('comments.store');

// Панель администратора (защищена AdminMiddleware, отдельный лейаут, управление постами и модерация)
Route::prefix('admin')->name('admin.')->middleware(AdminMiddleware::class)->group(function () {
    Route::get('/', [PostAdminController::class, 'index'])->name('posts.index');
    Route::get('/posts/create', [PostAdminController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostAdminController::class, 'store'])->name('posts.store');
    Route::get('/posts/{id}/edit', [PostAdminController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{id}', [PostAdminController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{id}', [PostAdminController::class, 'destroy'])->name('posts.destroy');
    Route::patch('/posts/{id}/publish', [PostAdminController::class, 'publish'])->name('posts.publish');
    Route::patch('/posts/{id}/unpublish', [PostAdminController::class, 'unpublish'])->name('posts.unpublish');

    // Модерация комментариев
    Route::get('/comments', [CommentModerationController::class, 'index'])->name('comments.index');
    Route::patch('/comments/{id}/approve', [CommentModerationController::class, 'approve'])->name('comments.approve');
    Route::delete('/comments/{id}', [CommentModerationController::class, 'destroy'])->name('comments.destroy');
});

// JSON API
Route::prefix('api/posts')->name('api.posts.')->group(function () {
    Route::get('/', [PostApiController::class, 'index'])->name('index');
    Route::post('/', [PostApiController::class, 'store'])->name('store');
    Route::get('/{id}', [PostApiController::class, 'show'])->name('show');
    Route::put('/{id}', [PostApiController::class, 'update'])->name('update');
    Route::delete('/{id}', [PostApiController::class, 'destroy'])->name('destroy');
});
