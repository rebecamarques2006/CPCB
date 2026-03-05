<?php

use Illuminate\Support\Facades\Route;

Route::view('/cpcb', 'pages.cpcb')->name('cpcb');
Route::view('/dados', 'pages.dados')->name('dados');
Route::get('/dados',
    function () {
        $ano = request('ano'); // default

        return view('pages.dados', compact('ano'));
    });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});
