@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div
            class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Dashboard Admin Laundry</h2>
                <p class="mb-0 text-light">Kelola layanan, mesin operasional, dan data pelanggan yang akan ditampilkan ke
                    pelanggan.</p>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light">
                    &larr; Kembali ke Login
                </button>
            </form>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-dark align-self-start mb-2">Modul A</span>
                        <h5 class="fw-bold">Kelola Layanan & Tarif</h5>
                        <p class="text-muted small flex-grow-1">Tambah, ubah harga, dan atur estimasi waktu paket laundry.
                        </p>
                        <a href="{{ url('/layanan') }}" class="btn btn-dark w-100 mt-3">Atur Modul A</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-dark align-self-start mb-2">Modul B</span>
                        <h5 class="fw-bold">Kelola Mesin & Peralatan</h5>
                        <p class="text-muted small flex-grow-1">Tambah inventaris mesin dan ubah status (Ready / Sedang
                            Digunakan / Maintenance).</p>
                        <a href="{{ url('/mesin') }}" class="btn btn-dark w-100 mt-3">Atur Modul B</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body d-flex flex-column">
                        <span class="badge bg-dark align-self-start mb-2">Modul C</span>
                        <h5 class="fw-bold">Kelola Data Pelanggan</h5>
                        <p class="text-muted small flex-grow-1">Input dan perbarui biodata pelanggan asrama serta catatan
                            khusus pakaian.</p>
                        <a href="{{ url('/pelanggan') }}" class="btn btn-dark w-100 mt-3">Atur Modul C</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection