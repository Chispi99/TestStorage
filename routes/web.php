<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\DocController;

Route::redirect('/', '/photos')->name('home');
Route::redirect('/dashboard', '/photos')->name('dashboard');

Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
Route::put('/photos/{photo}', [PhotoController::class, 'update'])->name('photos.update');
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

Route::get('/photos/list', [PhotoController::class, 'index'])->name('photos.list');

Route::get('/docs', [DocController::class, 'index'])->name('docs.index');
Route::post('/docs', [DocController::class, 'store'])->name('docs.store');
Route::put('/docs/{doc}', [DocController::class, 'update'])->name('docs.update');
Route::delete('/docs/{doc}', [DocController::class, 'destroy'])->name('docs.destroy');

require __DIR__.'/settings.php';
