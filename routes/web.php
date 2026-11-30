<?php

use App\Http\Controllers\LayananController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware('auth')->group(function () {
    Route::get('/home', function () {
        return redirect()->route('layanan.index');
    })->name('home');

    Route::resource('layanan', LayananController::class)->except(['create', 'show']);
});