<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PembayaranController;
Route::get('/', function () {
    return view('dashboard');
});

Route::get('/kendaraan', [KendaraanController::class, 'index']);
Route::get('/kendaraan/create', [KendaraanController::class, 'create']);
Route::post('/kendaraan/store', [KendaraanController::class, 'store']);
Route::get('/kendaraan/delete/{id}', [KendaraanController::class, 'delete']);

Route::get('/transaksi', [TransaksiController::class, 'index']);
Route::get('/masuk/{id}', [TransaksiController::class, 'masuk']);
Route::get('/keluar/{id}', [TransaksiController::class, 'keluar']);

Route::get('/pembayaran/{id}', [PembayaranController::class, 'bayar']);