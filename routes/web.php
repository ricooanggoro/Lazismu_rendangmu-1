<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.home');
});

Route::get('/Pembayaran', function () {
    return view('layouts.Pembayaran');
});

Route::get('/tunaikansekarangkambing', function () {
    return view('layouts.tunaikansekarangkambing');
});

Route::get('/tunaikanSekarangSapi', function () {
    return view('layouts.tunaikanSekarangSapi');
});

Route::get('/struktur-organisasi', function () {
    return view('layouts.strukturorganisasi');
});

Route::get('/pembayaranqurban', function () {
    return view('layouts.pembayaranqurban');
});

Route::get('/invoice', function () {
    return view('layouts.invoice');
});

Route::get('/Pembayaranberhasil', function () {
    return view('layouts.Pembayaranberhasil');
});

Route::get('/qurban', function () {
    return view('layouts.qurban');
});

Route::get('/home', function () {
    return view('layouts.home');
});
