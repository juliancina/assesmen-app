<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController; // 1. Pastikan Controller di-import

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 2. GANTI Route '/' default bawaan Laravel
// DULU: Route::get('/', function () { return view('welcome'); });
// SEKARANG: Arahkan ke TestController method dashboard
Route::get('/', [TestController::class, 'dashboard'])->name('dashboard');

// Route untuk Halaman Ujian (Berdasarkan ID Mapel)
Route::get('/exam/{subject}', [TestController::class, 'exam'])->name('exam.show');

// Route untuk Submit Jawaban
Route::post('/submit', [TestController::class, 'submit'])->name('exam.submit');