<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserImportController;
use App\Http\Controllers\ChunkUploadController;

Route::get('/', function () {
    return view('welcome');
});

// CSV import page (GET)
Route::get('/users/import', [UserImportController::class, 'index'])
    ->name('users.import.form');

// CSV upload (POST)
Route::post('/users/import', [UserImportController::class, 'import'])
    ->name('users.import');

// Chunk upload
Route::post('/upload/chunk', [ChunkUploadController::class, 'upload']);
