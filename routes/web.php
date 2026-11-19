<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\DocController;

// Redirección principal al gestor de fotos
Route::redirect('/', '/photos')->name('home');
Route::redirect('/dashboard', '/photos')->name('dashboard');

// Sección 1: Galería de Imágenes (/photos)
Route::get('/photos', [PhotoController::class, 'index'])->name('photos.index');
Route::post('/photos', [PhotoController::class, 'store'])->name('photos.store');
Route::put('/photos/{photo}', [PhotoController::class, 'update'])->name('photos.update');
Route::delete('/photos/{photo}', [PhotoController::class, 'destroy'])->name('photos.destroy');

// Alias de conveniencia
Route::get('/photos/list', [PhotoController::class, 'index'])->name('photos.list');

// Sección 2: Gestor de Documentos PDF (/docs)
Route::get('/docs', [DocController::class, 'index'])->name('docs.index');
Route::post('/docs', [DocController::class, 'store'])->name('docs.store');
Route::put('/docs/{doc}', [DocController::class, 'update'])->name('docs.update');
Route::delete('/docs/{doc}', [DocController::class, 'destroy'])->name('docs.destroy');

require __DIR__.'/settings.php';

