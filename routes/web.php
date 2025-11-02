<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/home');
});

Route::get('/login', 'App\Http\Controllers\AkunController@login');
Route::post('/login', 'App\Http\Controllers\AkunController@aksi_login');

Route::get('/logout', 'App\Http\Controllers\AkunController@aksi_logout');

// Route::get('/register', 'App\Http\Controllers\AkunController@register');
// Route::post('/register', 'App\Http\Controllers\AkunController@aksi_register');

Route::get('/home', 'App\Http\Controllers\MainController@home');

Route::get('/data/barang', 'App\Http\Controllers\BarangController@data_barang');
Route::get('/data/barang/tambah', 'App\Http\Controllers\BarangController@tambah_barang');
Route::post('/data/barang/tambah', 'App\Http\Controllers\BarangController@aksi_tambah_barang');


Route::get('/data/barang/edit/{id_barang}', 'App\Http\Controllers\BarangController@edit_barang');
Route::post('/data/barang/edit/{id_barang}', 'App\Http\Controllers\BarangController@aksi_edit_barang');

Route::get('/laporan/barang', 'App\Http\Controllers\BarangController@laporanbarang');
Route::post('/laporan/barang/print', 'App\Http\Controllers\BarangController@print_laporan_barang');

Route::get('/data/barang/hapus/{id_barang}', 'App\Http\Controllers\BarangController@aksi_hapus_barang');

Route::get('/data/user', 'App\Http\Controllers\AkunController@c_info_akun');
Route::get('/data/karyawan', 'App\Http\Controllers\AkunController@c_info_karyawan');
Route::get('/data/customer', 'App\Http\Controllers\AkunController@c_info_customer');


Route::get('/data/user/tambah', 'App\Http\Controllers\AkunController@tambah_user');
Route::post('/data/user/tambah', 'App\Http\Controllers\AkunController@aksi_tambah_user');

Route::get('/data/user/edit/{id_user}', 'App\Http\Controllers\AkunController@edit_user');
Route::post('/data/user/edit/{id_user}', 'App\Http\Controllers\AkunController@aksi_edit_user');

Route::get('/data/user/hapus/{id_user}', 'App\Http\Controllers\AkunController@aksi_hapus_user');

Route::get('/transaksi', 'App\Http\Controllers\BarangController@transaksi_barang');

Route::get('/data/transaksi', 'App\Http\Controllers\BarangController@transaksi_barang');

Route::get('/data/transaksi/tambah', 'App\Http\Controllers\BarangController@tambah_transaksi');
Route::post('/data/transaksi/tambah', 'App\Http\Controllers\BarangController@aksi_tambah_transaksi');

Route::get('/data/transaksi/edit/{id_transaksi}', 'App\Http\Controllers\BarangController@edit_transaksi');
Route::post('/data/transaksi/edit/{id_transaksi}', 'App\Http\Controllers\BarangController@aksi_edit_transaksi');

Route::get('/data/transaksi/detail/{id_transaksi}', 'App\Http\Controllers\BarangController@detail_transaksi');

Route::get('/data/transaksi/edit/{id_transaksi}', 'App\Http\Controllers\BarangController@edit_transaksi');
Route::post('/data/transaksi/edit/{id_transaksi}', 'App\Http\Controllers\BarangController@aksi_edit_transaksi');

Route::get('/data/transaksi/hapus/{id_transaksi}', 'App\Http\Controllers\BarangController@aksi_hapus_transaksi');

Route::post('/laporan/barang/pdf', 'App\Http\Controllers\BarangController@pdf_laporan_barang');

Route::post('/laporan/barang/excel', 'App\Http\Controllers\BarangController@excel_laporan_barang');
