<?php

use App\Http\Controllers\MesinController;
use App\Http\Controllers\PelangganController;
use App\Models\Mesin;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Auth::routes();

$adminRoles = ['owner', 'modul_a', 'modul_b', 'modul_c', 'modul_d'];

Route::get('/home', function () use ($adminRoles) {
    if (Auth::check() && in_array(Auth::user()->role, $adminRoles, true)) {
        return redirect()->route('admin.dashboard');
    }

    return redirect()->route('laundry.asrama');
})->middleware('auth')->name('home');

// POV ADMIN (Mengatur Semua Modul - CRUD)
Route::middleware(['auth', 'role:owner,modul_a,modul_b,modul_c,modul_d'])->group(function () {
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