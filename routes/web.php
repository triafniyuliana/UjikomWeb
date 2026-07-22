<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::resource('kategori', KategoriController::class);
Route::post('supplier/import', [SupplierController::class, 'import'])->name('supplier.import');
Route::resource('supplier', SupplierController::class);
Route::resource('barang', BarangController::class);
Route::post('barang/import', [BarangController::class, 'import'])->name('barang.import');
Route::get('penjualan/excel', [PenjualanController::class, 'exportExcel'])->name('penjualan.excel');
Route::get('penjualan/pdf', [PenjualanController::class, 'exportPdf'])->name('penjualan.pdf');
Route::get('penjualan/{id}/cetak', [PenjualanController::class, 'cetak'])->name('penjualan.cetak');

Route::resource('penjualan', PenjualanController::class)->only(['index', 'show']);

Route::get('/supplier/{id}/email', [SupplierController::class, 'showEmailForm'])
    ->name('supplier.email');

Route::post('/supplier/{id}/email', [SupplierController::class, 'sendEmail'])
    ->name('supplier.sendEmail');