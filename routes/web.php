<?php

use App\Http\Controllers\Admin\AlbumController as AdminAlbumController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PhotoController as AdminPhotoController;
use App\Http\Controllers\Admin\SchoolLocationController as AdminSchoolLocationController;
use App\Http\Controllers\Site\AlbumController;
use App\Http\Controllers\Site\CommentController;
use App\Http\Controllers\Site\GalleryController;
use App\Http\Controllers\Site\HomeController;
use App\Http\Controllers\Site\LikeController;
use App\Http\Controllers\Site\PetaController;
use App\Http\Controllers\Site\PhotoController;
use App\Http\Controllers\Site\TentangController;
use App\Http\Controllers\Site\UploadController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galeri');
Route::get('/album', [AlbumController::class, 'index'])->name('album.index');
Route::get('/album/{album:slug}', [AlbumController::class, 'show'])->name('album.show');
Route::get('/foto/{photo}', [PhotoController::class, 'show'])->name('foto.show');
Route::get('/tentang', [TentangController::class, 'index'])->name('tentang');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');

Route::post('/foto/{photo}/like', [LikeController::class, 'store'])
    ->middleware('throttle:300,1')
    ->name('foto.like');
Route::post('/foto/{photo}/komentar', [CommentController::class, 'store'])
    ->middleware('throttle:300,1')
    ->name('foto.komentar');

/*
|--------------------------------------------------------------------------
| Autentikasi Admin
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('admin.login.submit');
Route::match(['get', 'post'], '/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');

/*
|--------------------------------------------------------------------------
| Dashboard Admin (khusus admin yang sudah login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('albums', [AdminAlbumController::class, 'index'])->name('albums.index');
    Route::get('albums/create', [AdminAlbumController::class, 'create'])->name('albums.create');
    Route::post('albums', [AdminAlbumController::class, 'store'])->name('albums.store');
    Route::get('albums/{album:id}/edit', [AdminAlbumController::class, 'edit'])->name('albums.edit');
    Route::put('albums/{album:id}', [AdminAlbumController::class, 'update'])->name('albums.update');
    Route::delete('albums/{album:id}', [AdminAlbumController::class, 'destroy'])->name('albums.destroy');

    Route::get('photos', [AdminPhotoController::class, 'index'])->name('photos.index');
    Route::post('photos/bulk-delete', [AdminPhotoController::class, 'bulkDestroy'])->name('photos.bulk-delete');
    Route::get('photos/{photo}/edit', [AdminPhotoController::class, 'edit'])->name('photos.edit');
    Route::put('photos/{photo}', [AdminPhotoController::class, 'update'])->name('photos.update');
    Route::delete('photos/{photo}', [AdminPhotoController::class, 'destroy'])->name('photos.destroy');

    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

    Route::get('location/edit', [AdminSchoolLocationController::class, 'edit'])->name('location.edit');
    Route::put('location', [AdminSchoolLocationController::class, 'update'])->name('location.update');
});

/*
|--------------------------------------------------------------------------
| Upload Album & Foto (khusus admin)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth.admin'])->prefix('admin')->group(function () {
    Route::get('unggah', [UploadController::class, 'create'])->name('unggah.create');
    Route::post('unggah', [UploadController::class, 'store'])->name('unggah.store');
});

/*
|--------------------------------------------------------------------------
| Route bawaan (Inertia) untuk user terdaftar
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
