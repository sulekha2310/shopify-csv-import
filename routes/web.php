<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UploadController;

Route::get('/', [UploadController::class, 'index'])->name('upload.index');
Route::post('/upload', [UploadController::class, 'store'])->name('upload.store');
Route::get('/upload/{upload}', [UploadController::class, 'show'])->name('upload.show');

// Route::get('/', function () {
//     return view('welcome');
// });
