<?php

use App\Http\Controllers\Admin\ActivityLogController as AdminActivityLogController;
use App\Http\Controllers\Admin\ArticleReviewController as AdminArticleReviewController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CommentModerationController as AdminCommentModerationController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\ArticleDetailController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Writer\ArticleController as WriterArticleController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');

    Route::get('/artikel/{slug}', [ArticleDetailController::class, 'show'])->name('articles.show');
    Route::post('/artikel/{article}/bookmark', [BookmarkController::class, 'toggle'])->name('articles.bookmark');

    Route::post('/artikel/{article}/komentar', [CommentController::class, 'store'])->name('comments.store');
    Route::post('/komentar/{comment}/report', [CommentController::class, 'report'])->name('comments.report');
    Route::delete('/komentar/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:writer,admin')->prefix('writer')->name('writer.')->group(function () {
        Route::get('/dashboard', [WriterArticleController::class, 'index'])->name('dashboard');
        Route::get('/articles/create', [WriterArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [WriterArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [WriterArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [WriterArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{article}', [WriterArticleController::class, 'destroy'])->name('articles.destroy');
    });

    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/articles/{article}/review', [AdminArticleReviewController::class, 'show'])->name('articles.review');
        Route::post('/articles/{article}/approve', [AdminArticleReviewController::class, 'approve'])->name('articles.approve');
        Route::post('/articles/{article}/reject', [AdminArticleReviewController::class, 'reject'])->name('articles.reject');

        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.updateRole');

        Route::get('/comments', [AdminCommentModerationController::class, 'index'])->name('comments.index');
        Route::post('/comments/{comment}/keep', [AdminCommentModerationController::class, 'keep'])->name('comments.keep');
        Route::delete('/comments/{comment}', [AdminCommentModerationController::class, 'destroy'])->name('comments.destroy');

        Route::get('/activity-logs', [AdminActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/activity-logs/pdf', [AdminActivityLogController::class, 'exportPdf'])->name('activity-logs.pdf');

        Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [AdminReportController::class, 'exportPdf'])->name('reports.pdf');
    });
});

require __DIR__.'/auth.php';
