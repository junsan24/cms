<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use Illuminate\Support\Facades\Route;
use Termwind\Components\Raw;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/dashboard', function () {
    return view('admin.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/admin/profile', [AdminProfileController::class, 'index'])->name('admin.profile');
    Route::post('/admin/profile/update', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    Route::post('/admin/password/update', [AdminProfileController::class, 'updatePassword'])->name('admin.password.update');

    Route::controller(ReviewController::class)->group(function () {
        Route::get('/admin/reviews', 'index')->name('admin.reviews.index');
        Route::get('/admin/reviews/create', 'create')->name('admin.reviews.create');
        Route::post('/admin/reviews/store', 'store')->name('admin.reviews.store');
        Route::get('/admin/reviews/edit/{id}', 'edit')->name('admin.reviews.edit');
        Route::post('/admin/reviews/update', 'update')->name('admin.reviews.update');
        Route::get('/admin/reviews/delete/{id}', 'delete')->name('admin.reviews.delete');
    });

    Route::get('/admin/banner/edit', [BannerController::class, 'edit'])->name('admin.banner.edit');
    Route::post('/admin/banner/update', [BannerController::class, 'update'])->name('admin.banner.update');
});

require __DIR__.'/auth.php';

Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

Route::post('/admin/email-verification', [AdminController::class, 'emailVerification'])->name('email.verification');

Route::get('/admin/verification', [AdminController::class, 'loginVerify'])->name('verify');
Route::post('/admin/verify', [AdminController::class, 'verify'])->name('login.verify');
