
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminTamuController;
use App\Http\Controllers\AdminKunjunganController;
use App\Http\Controllers\AdminDokumentasiController;

/*
|--------------------------------------------------------------------------
| HALAMAN TAMU
|--------------------------------------------------------------------------
*/

// Halaman utama
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Form registrasi
Route::get('/registrasi', [RegistrasiController::class, 'create'])
    ->name('registrasi');

// Simpan registrasi
Route::post('/registrasi', [RegistrasiController::class, 'store'])
    ->name('registrasi.simpan');

// Registrasi berhasil
Route::get('/registrasi/berhasil/{id}', [RegistrasiController::class, 'berhasil'])
    ->name('registrasi.berhasil');


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

// Login admin
Route::get('/admin/login', [AdminController::class, 'login'])
    ->name('admin.login');

// Proses login
Route::post('/admin/login', [AdminController::class, 'prosesLogin'])
    ->name('admin.login.proses');

// Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

// Halaman rekap seluruh kunjungan
Route::get('/admin/rekap', [AdminController::class, 'rekap'])
    ->name('admin.rekap');

// Download rekap kunjungan PDF
Route::get('/admin/rekap/pdf', [AdminController::class, 'downloadRekapPdf'])
    ->name('admin.rekap.pdf');


/*
|--------------------------------------------------------------------------
| DATA TAMU
|--------------------------------------------------------------------------
*/

Route::get('/admin/tamu', [AdminTamuController::class, 'index'])
    ->name('admin.tamu');

Route::delete('/admin/tamu/{id}', [AdminTamuController::class, 'destroy'])
    ->name('admin.tamu.hapus');


/*
|--------------------------------------------------------------------------
| DATA KUNJUNGAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/kunjungan', [AdminKunjunganController::class, 'index'])
    ->name('admin.kunjungan');

Route::post('/admin/kunjungan/{id}/terlaksana', [AdminKunjunganController::class, 'terlaksana'])
    ->name('admin.kunjungan.terlaksana');


/*
|--------------------------------------------------------------------------
| DOKUMENTASI
|--------------------------------------------------------------------------
*/

// Halaman dokumentasi
Route::get('/admin/dokumentasi', [AdminDokumentasiController::class, 'index'])
    ->name('admin.dokumentasi');

// Upload dokumentasi
Route::post('/admin/dokumentasi', [AdminDokumentasiController::class, 'store'])
    ->name('admin.dokumentasi.simpan');

// Hapus dokumentasi
Route::delete('/admin/dokumentasi/{id}', [AdminDokumentasiController::class, 'destroy'])
    ->name('admin.dokumentasi.hapus');


/*
|--------------------------------------------------------------------------
| SISTEM
|--------------------------------------------------------------------------
*/

// Halaman registrasi dari admin
Route::get('/admin/registrasi', function () {
    return redirect()->route('registrasi');
})->name('admin.registrasi');

// Logout
Route::get('/admin/logout', [AdminController::class, 'logout'])
    ->name('admin.logout');
