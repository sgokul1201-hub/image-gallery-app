<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;

Route::get('/', [ImageController::class, 'index']);
Route::post('/upload', [ImageController::class, 'upload'])->name('upload');

Route::get('/image/{id}', [ImageController::class, 'show'])->name('image.show');
Route::delete('/image/{id}', [ImageController::class, 'destroy'])->name('image.delete');
