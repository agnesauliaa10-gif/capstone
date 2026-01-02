<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/manajemen-bap', function () {
    return view('manajemen-bap');
});

Route::get('/rekapitulasi', function () {
    return view('rekapitulasi');
});

Route::get('/pengaturan', function () {
    return view('pengaturan');
});

Route::get('/pengguna', function () {
    return view('pengguna');
});
