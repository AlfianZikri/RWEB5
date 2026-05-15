<?php

use Illuminate\Support\Facades\Route;

// Routing tanpa parameter
Route::get('/hello', function () {
    return 'Hello, World!';
});

Route::get('/about', function () {
    return 'Ini halaman About';
});

// Routing menggunakan parameter
Route::get('/user/{nama}', function ($nama) {
    return 'Halo User: ' . $nama;
});

Route::get('/umur/{angka}', function ($angka) {
    return 'Umur anda: ' . $angka;
});

Route::get('/kota/{namaKota}', function ($namaKota) {
    return 'Anda berasal dari kota: ' . $namaKota;
});