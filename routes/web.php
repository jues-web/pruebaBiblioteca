<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicBookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;

Route::get('/', [PublicBookController::class, 'index'])->name('home');
Route::get('/books/{book}', [PublicBookController::class, 'show'])->name('books.show');
Route::get('/books/{book}/download', [PublicBookController::class, 'download'])->name('books.download');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('books', AdminBookController::class)->except(['show']);
});
