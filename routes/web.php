<?php

use App\Http\Controllers\DataPelangganController;
use App\Http\Controllers\LayananTarifController;
use App\Http\Controllers\MesinPeralatanController;
use App\Models\Mesin;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Auth::routes();

Route::get('/home', function () {
    $user = Auth::user();

    return match ($user->role) {
        'founder' => redirect()->route('founder.dashboard'),
        'owner'   => redirect()->route('owner.dashboard'),
        'staff'   => match ($user->modul) {
            'modul_a' => redirect()->route('layanan-tarif.index'),
            'modul_b' => redirect()->route('mesin-peralatan.index'),
            'modul_c' => redirect()->route('data-pelanggan.index'),
            // 'modul_d' => redirect()->route('bahan-pembersih.index'),
            default   => redirect('/login')->with('error', 'Modul staff belum diatur.'),
        },
        'customer' => redirect()->route('laundry.asrama'),
        default    => redirect('/login'),
    };
})->middleware('auth')->name('home');

// FOUNDER (resources/views/founder/...)
Route::middleware(['auth', 'role:founder'])->prefix('founder')->name('founder.')->group(function () {
    Route::get('/dashboard', function () {
        return view('founder.dashboard');
    })->name('dashboard');
});

// OWNER (resources/views/owner/...)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        return view('owner.dashboard', [
            'namaOutlet' => $user->nama_outlet,
        ]);
    })->name('dashboard');
});

// MODUL A - Layanan & Tarif (Owner + Staff modul_a)
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    if (class_exists(LayananTarifController::class)) {
        Route::resource('layanan-tarif', LayananTarifController::class)
            ->middleware('modul:modul_a');
    }
});

// MODUL B - Mesin & Peralatan (Owner + Staff modul_b)
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::resource('mesin-peralatan', MesinPeralatanController::class)
        ->middleware('modul:modul_b');
});

// MODUL C - Data Pelanggan (Owner + Staff modul_c)
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::resource('data-pelanggan', DataPelangganController::class)
        ->middleware('modul:modul_c');
});

// MODUL D - Bahan Pembersih (Owner + Staff modul_d)
// Route::middleware(['auth', 'role:owner,staff'])->group(function () {
//     if (class_exists(\App\Http\Controllers\BahanPembersihController::class)) {
//         Route::resource('bahan-pembersih', \App\Http\Controllers\BahanPembersihController::class)
//             ->middleware('modul:modul_d');
//     } else {
//         Route::get('/bahan-pembersih', function () {
//             return view('bahan-pembersih.index');
//         })->middleware('modul:modul_d')->name('bahan-pembersih.index');
//     }
// });

// POV CUSTOMER
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/laundry-asrama', function () {
        $layanans   = class_exists(\App\Models\LayananTarif::class) ? \App\Models\LayananTarif::all() : collect();
        $mesins     = Mesin::all();
        $pelanggans = Pelanggan::all();

        return view('customer.laundry_asrama', compact('layanans', 'mesins', 'pelanggans'));
    })->name('laundry.asrama');
});