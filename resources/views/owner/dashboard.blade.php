@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div
        class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Owner</h2>
            <p class="mb-0 text-light">
                Outlet: <strong>{{ $namaOutlet ?? 'Belum Diatur' }}</strong> &mdash; Halo,
                <strong>{{ Auth::user()->name }}</strong>!
            </p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light">Logout</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-primary mb-2">Modul A</span>
                        <h5 class="fw-bold">Layanan & Tarif</h5>
                        <p class="text-muted small">Kelola jenis layanan laundry, harga reguler, dan harga express.</p>
                    </div>
                    <a href="{{ route('layanan-tarif.index') }}" class="btn btn-dark mt-3">Kelola Layanan</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-success mb-2">Modul B</span>
                        <h5 class="fw-bold">Mesin & Peralatan</h5>
                        <p class="text-muted small">Pantau status ketersediaan mesin cuci, pengering, dan kapasitasnya.
                        </p>
                    </div>
                    <a href="{{ route('mesin-peralatan.index') }}" class="btn btn-dark mt-3">Kelola Mesin</a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge bg-warning text-dark mb-2">Modul C</span>
                        <h5 class="fw-bold">Data Pelanggan</h5>
                        <p class="text-muted small">Kelola data pelanggan asrama serta catatan penanganan khusus.</p>
                    </div>
                    <a href="{{ route('data-pelanggan.index') }}" class="btn btn-dark mt-3">Kelola Pelanggan</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection