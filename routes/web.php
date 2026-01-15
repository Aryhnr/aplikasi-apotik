<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('obat', ObatController::class);

Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
Route::get('transaksi/create', [TransaksiController::class, 'create'])->name('transaksi.create');
Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
Route::get('transaksi/{id}', [TransaksiController::class, 'show'])->name('transaksi.show');
Route::get('transaksi/{id}/struk', [TransaksiController::class, 'struk'])->name('transaksi.struk');

Route::resource('distributor', DistributorController::class);

Route::get('laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
Route::get('laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
