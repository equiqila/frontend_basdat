<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('auth.login-mahasiswa-dosen');
});

// Login Routes
Route::get('/login', function () {
    return view('auth.login-mahasiswa-dosen');
})->name('login');

Route::get('/admin/login', function () {
    return view('auth.login-admin');
})->name('admin.login');

Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/admin/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// Admin
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->name('admin.dashboard');

Route::get('/admin/mahasiswa', function () {
    return view('admin.mahasiswa');
})->name('admin.mahasiswa');

Route::get('/admin/dosen', function () {
    return view('admin.dosen');
})->name('admin.dosen');

Route::get('/admin/pendaftaran-mahasiswa', function () {
    return view('admin.pendaftaran-mahasiswa');
})->name('admin.pendaftaran-mahasiswa');

Route::get('/admin/pendaftaran-dosen', function () {
    return view('admin.pendaftaran-dosen');
})->name('admin.pendaftaran-dosen');

// Dosen
Route::get('/dosen/dashboard', function () {
    return view('dosen.dashboard');
})->name('dosen.dashboard');

Route::get('/dosen/jadwal', function () {
    return view('dosen.jadwal');
})->name('dosen.jadwal');

// Mahasiswa
Route::get('/mahasiswa/dashboard', function () {
    return view('mahasiswa.dashboard');
})->name('mahasiswa.dashboard');

Route::get('/mahasiswa/jadwal', function () {
    return view('mahasiswa.jadwal');
})->name('mahasiswa.jadwal');

