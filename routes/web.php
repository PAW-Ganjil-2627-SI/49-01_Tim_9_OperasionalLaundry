<?php

use App\Http\Controllers\DataPelangganController;
use App\Http\Controllers\LayananTarifController;
use App\Http\Controllers\MesinPeralatanController;
use App\Models\DataPelanggan;
use App\Models\LayananTarif;
use App\Models\Order;
use App\Models\Outlet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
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
            default   => redirect('/login')->with('error', 'Modul staff belum diatur.'),
        },
        'customer' => redirect()->route('laundry.asrama'),
        default    => redirect('/login'),
    };
})->middleware('auth')->name('home');

// FOUNDER PORTAL (mirip /cpanel)
Route::prefix('founder')->name('founder.')->group(function () {
    Route::get('/login', function () {
        if (Auth::check() && Auth::user()->role === 'founder') {
            return redirect()->route('founder.dashboard');
        }

        return view('founder.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Email atau password Founder tidak valid.',
            ])->onlyInput('email');
        }

        if (Auth::user()->role !== 'founder') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun ini bukan akun Founder.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->route('founder.dashboard');
    })->name('login.submit');

    Route::middleware(['auth', 'role:founder'])->group(function () {
        Route::get('/dashboard', function () {
            $owners = User::where('role', 'owner')
                ->with(['outlets.staff'])
                ->latest()
                ->get();

            $totalOutlets = Outlet::count();
            $totalStaff = User::where('role', 'staff')->count();

            return view('founder.dashboard', [
                'owners'       => $owners,
                'totalOutlets' => $totalOutlets,
                'totalStaff'   => $totalStaff,
            ]);
        })->name('dashboard');

        Route::delete('/owners/{owner}', function (User $owner) {
            abort_if($owner->role !== 'owner', 404);

            $namaOutlet = $owner->nama_outlet ?: $owner->name;

            DB::transaction(function () use ($owner) {
                $outletIds = Outlet::where('user_id', $owner->id)->pluck('id');

                if ($outletIds->isNotEmpty()) {
                    User::where('role', 'staff')
                        ->whereIn('outlet_id', $outletIds)
                        ->delete();

                    LayananTarif::whereIn('outlet_id', $outletIds)->delete();
                    DataPelanggan::whereIn('outlet_id', $outletIds)->delete();
                    Order::whereIn('outlet_id', $outletIds)->delete();

                    if (class_exists(\App\Models\MesinPeralatan::class)) {
                        \App\Models\MesinPeralatan::whereIn('outlet_id', $outletIds)->delete();
                    }

                    Outlet::whereIn('id', $outletIds)->delete();
                }

                // Hapus juga jika ada akun staff yang langsung terikat ke user_id/outlet_id
                User::where('role', 'staff')
                    ->where('nama_outlet', $owner->nama_outlet)
                    ->delete();

                $owner->delete();
            });

            return redirect()->route('founder.dashboard')
                ->with('success', "Akun owner {$owner->name} ({$namaOutlet}) beserta cabang, staff, dan data terkait berhasil dihapus.");
        })->name('owners.destroy');
    });
});

// OWNER (resources/views/owner/...)
Route::middleware(['auth', 'role:owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $outlets = Outlet::with('staff')->where('user_id', $user->id)->latest()->get();
        $activeOutletId = session('active_outlet_id');

        // Jika belum ada di session atau tidak milik owner ini, pakai cabang pertama
        if (!$activeOutletId || !$outlets->contains('id', $activeOutletId)) {
            $activeOutletId = $outlets->first()?->id;
            if ($activeOutletId) {
                session(['active_outlet_id' => $activeOutletId]);
            }
        }

        return view('owner.dashboard', [
            'namaOutlet'     => $user->nama_outlet,
            'outlets'        => $outlets,
            'activeOutletId' => $activeOutletId,
        ]);
    })->name('dashboard');

    Route::post('/outlets', function (Request $request) {
        $validated = $request->validate([
            'cabang' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
        ]);

        $outlet = Outlet::create([
            'user_id' => Auth::id(),
            'cabang'  => $validated['cabang'],
            'alamat'  => $validated['alamat'] ?? null,
        ]);

        session(['active_outlet_id' => $outlet->id]);

        return redirect()->route('owner.dashboard')
            ->with('success', 'Cabang baru berhasil ditambahkan.');
    })->name('outlets.store');

    Route::post('/outlets/{outlet}/select', function (Outlet $outlet) {
        abort_if($outlet->user_id !== Auth::id(), 403);

        session(['active_outlet_id' => $outlet->id]);

        return redirect()->route('owner.dashboard')
            ->with('success', "Cabang aktif: {$outlet->cabang}");
    })->name('outlets.select');

    Route::delete('/outlets/{outlet}', function (Outlet $outlet) {
        abort_if($outlet->user_id !== Auth::id(), 403);

        $namaCabang = $outlet->cabang;
        $deletedId = $outlet->id;

        DB::transaction(function () use ($outlet) {
            User::where('outlet_id', $outlet->id)
                ->where('role', 'staff')
                ->delete();

            LayananTarif::where('outlet_id', $outlet->id)->delete();
            DataPelanggan::where('outlet_id', $outlet->id)->delete();
            Order::where('outlet_id', $outlet->id)->delete();

            if (class_exists(\App\Models\MesinPeralatan::class)) {
                \App\Models\MesinPeralatan::where('outlet_id', $outlet->id)->delete();
            }

            $outlet->delete();
        });

        if ((int) session('active_outlet_id') === (int) $deletedId) {
            $nextOutlet = Outlet::where('user_id', Auth::id())->latest()->first();
            if ($nextOutlet) {
                session(['active_outlet_id' => $nextOutlet->id]);
            } else {
                session()->forget('active_outlet_id');
            }
        }

        return redirect()->route('owner.dashboard')
            ->with('success', "Cabang {$namaCabang} beserta staff dan data terkait berhasil dihapus.");
    })->name('outlets.destroy');

    Route::post('/outlets/{outlet}/staff', function (Request $request, Outlet $outlet) {
        abort_if($outlet->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'modul'    => ['required', 'in:modul_a,modul_b,modul_c'],
        ]);

        User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'password'    => Hash::make($validated['password']),
            'role'        => 'staff',
            'modul'       => $validated['modul'],
            'outlet_id'   => $outlet->id,
            'nama_outlet' => Auth::user()->nama_outlet,
        ]);

        return redirect()->route('owner.dashboard')
            ->with('success', "Staff {$validated['name']} berhasil ditambahkan ke cabang {$outlet->cabang}.");
    })->name('outlets.staff.store');

    Route::delete('/outlets/{outlet}/staff/{staff}', function (Outlet $outlet, User $staff) {
        abort_if($outlet->user_id !== Auth::id(), 403);
        abort_if((int) $staff->outlet_id !== (int) $outlet->id || $staff->role !== 'staff', 404);

        $staff->delete();

        return redirect()->route('owner.dashboard')
            ->with('success', 'Akun staff berhasil dihapus.');
    })->name('outlets.staff.destroy');
});

// MODUL A - Layanan & Tarif (Owner + Staff modul_a)
Route::middleware(['auth', 'role:owner,staff'])->group(function () {
    Route::resource('layanan-tarif', LayananTarifController::class)
        ->middleware('modul:modul_a');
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
    Route::get('/laundry-asrama', function (Request $request) {
        $outlets = Outlet::with('owner')->orderBy('id')->get();
        $selectedOutletId = (int) $request->query('outlet_id', $outlets->first()?->id ?? 0);

        $layananByOutlet = LayananTarif::whereIn('outlet_id', $outlets->pluck('id'))
            ->get()
            ->groupBy('outlet_id');

        $orders = Order::with('outlet.owner')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('customer.dashboard', [
            'outlet'           => $outlets,
            'selectedOutletId' => $selectedOutletId,
            'layananByOutlet'  => $layananByOutlet,
            'order'            => $orders,
        ]);
    })->name('laundry.asrama');

    Route::post('/laundry-asrama/order', function (Request $request) {
        $validated = $request->validate([
            'outlet_id'  => ['required', 'exists:outlet,id'],
            'id_layanan' => ['required', 'string'],
            'tipe_harga' => ['required', 'in:reguler,express'],
            'berat_kg'   => ['required', 'numeric', 'min:0.1'],
            'catatan'    => ['nullable', 'string'],
        ]);

        $layanan = LayananTarif::where('outlet_id', $validated['outlet_id'])
            ->where('id_layanan', $validated['id_layanan'])
            ->firstOrFail();

        $hargaSatuan = $validated['tipe_harga'] === 'express'
            ? (int) $layanan->harga_express
            : (int) $layanan->harga_reguler;

        $totalHarga = (int) round((float) $validated['berat_kg'] * $hargaSatuan);

        Order::create([
            'user_id'      => Auth::id(),
            'outlet_id'    => (int) $validated['outlet_id'],
            'layanan_nama' => "{$layanan->nama_layanan} (" . ucfirst($validated['tipe_harga']) . ")",
            'berat_kg'     => $validated['berat_kg'],
            'total_harga'  => $totalHarga,
            'status'       => 'menunggu',
            'catatan'      => $validated['catatan'] ?? null,
        ]);

        return redirect()
            ->route('laundry.asrama', ['outlet_id' => $validated['outlet_id']])
            ->with('success', 'Orderan berhasil dibuat.');
    })->name('laundry.asrama.order.store');
});

// Endpoint API untuk praktikum deployment
//? bunnies = nama tabel — bunny = nama model
// * Example
/*  Route::get('api/bunnies', function () {
   return \App\Models\Bunny::all(); 
}); */

//! Endpoint Individu C (Evan)
//? Modul Data Pelanggan
Route::get('/api/data-pelanggan', function () {
    return \App\Models\DataPelanggan::all();
});

//! Endpoint Individu A (Naya)
//? Modul Layanan dan Tarif
Route::get('/api/layanan-tarif', function () {
    return \App\Models\LayananTarif::all();
});

//! Endpoint Individu B (Aldo)
//? Modul Kategori Mesin
Route::get('/api/kategori-mesin', function () {
    return \App\Models\KategoriMesin::all();
});
