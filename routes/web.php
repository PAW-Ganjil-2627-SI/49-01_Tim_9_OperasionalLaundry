<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MesinController;
use App\Http\Controllers\PelangganController;
use App\Models\Mesin;
use App\Models\Pelanggan;

Route::redirect('/', '/login');

Auth::routes();

Route::get('/home', function () {
    if (Auth::check() && Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('laundry.asrama');
})->middleware('auth')->name('home');

// POV ADMIN (Mengatur Semua Modul - CRUD)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    if (class_exists(\App\Http\Controllers\LayananController::class)) {
        Route::resource('layanan', \App\Http\Controllers\LayananController::class);
    }

    Route::resource('mesin', MesinController::class);
    Route::resource('pelanggan', PelangganController::class);
});

// POV PELANGGAN (Hanya Melihat Data Admin)
Route::middleware(['auth', 'role:pelanggan'])->group(function () {
    Route::get('/laundry-asrama', function () {
        $layanans   = class_exists(\App\Models\LayananTarif::class) ? \App\Models\LayananTarif::all() : collect();
        $mesins     = Mesin::all();
        $pelanggans = Pelanggan::all();

        return view('customer.laundry_asrama', compact('layanans', 'mesins', 'pelanggans'));
    })->name('laundry.asrama');
});