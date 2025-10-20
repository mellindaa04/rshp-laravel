<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\JenisHewanController;
use App\Http\Controllers\RasHewanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PemilikController;
use App\Http\Controllers\PetController;

Route::get('/ras-hewan', [RasHewanController::class, 'index']);
Route::get('/roles', [RoleController::class, 'index']);
Route::get('/users', [UserController::class, 'index']);
Route::get('/pemilik', [PemilikController::class, 'index']);
Route::get('/pet', [PetController::class, 'index']);
Route::get('/jenis-hewan', [JenisHewanController::class, 'index']);

Route::get('/cek-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return "✅ Koneksi ke database berhasil!";
    } catch (\Exception $e) {
        return "❌ Gagal koneksi: " . $e->getMessage();
    }
});

Route::get('/', [SiteController::class, 'home']);
Route::get('/home', [SiteController::class, 'home']);
Route::get('/layanan', [SiteController::class, 'layanan']);
Route::get('/struktur', [SiteController::class, 'struktur']);
Route::get('/kontak', [SiteController::class, 'kontak']);
Route::get('/login', [SiteController::class, 'login']);