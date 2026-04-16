<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController; // <-- Pastikan baris ini ada

// HAPUS atau Komentar baris bawaan ini jika masih ada:
// Route::get('/', function () {
//     return view('welcome');
// });

// GANTI dengan ini:
Route::get('/', [ProjectController::class, 'index'])->name('projects.index');
Route::post('/scrape/{id}', [ProjectController::class, 'scrape'])->name('projects.scrape');
Route::post('/analyze/{id}', [ProjectController::class, 'analyze'])->name('projects.analyze');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::get('/projects/{id}', [ProjectController::class, 'show'])->name('projects.show');
Route::post('/comments/{id}/update', [ProjectController::class, 'updateComment'])->name('comments.update');