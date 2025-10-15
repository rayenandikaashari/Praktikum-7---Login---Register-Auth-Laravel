<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return view('halaman.home');
})->middleware('auth');

Route::get('/', function () {
    return view('auth.login');
})->middleware('auth');


Route::get('/funfact', function () {
    return view('halaman.funfact');
})->middleware('auth');

Route::get('/buku', [App\Http\Controllers\bukuController::class, 'index'])->middleware('auth');
Route::get('/tambahbuku', [App\Http\Controllers\bukuController::class, 'create'])->middleware('auth');
Route::post('/simpanbuku', [App\Http\Controllers\bukuController::class, 'store'])->middleware('auth');

Route::get('/mahasiswa', [App\Http\Controllers\mahasiswaController::class, 'index'])->middleware('auth');
Route::get('/tambahmahasiswa', [App\Http\Controllers\mahasiswaController::class, 'create'])->middleware('auth');
Route::post('/simpanmahasiswa', [App\Http\Controllers\mahasiswaController::class, 'store'])->middleware('auth');
