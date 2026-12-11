@extends('layouts.app')

@section('content')
<div class="container py-4">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @php
    $activeOutlet = $outlets->firstWhere('id', $activeOutletId) ?? $outlets->first();
    @endphp

    <div
        class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Owner</h2>
            <p class="mb-0 text-light">
                Outlet: <strong>{{ $namaOutlet ?? 'Belum Diatur' }}</strong>
                @if ($activeOutlet)
                &bull; Cabang Aktif: <strong>{{ $activeOutlet->cabang }}</strong>
                @endif
                &mdash; Halo, <strong>{{ Auth::user()->name }}</strong>!
            </p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light">Logout</button>
        </form>
    </div>

    {{-- Section Daftar Cabang + Tombol + di Kanan Atas --}}
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="fw-bold mb-0">Daftar Cabang</h4>
                <small class="text-muted">Pilih cabang yang sedang dikelola atau tambah cabang baru</small>
            </div>
            <button type="button" class="btn btn-dark fw-bold" data-bs-toggle="modal"
                data-bs-target="#tambahCabangModal" title="Tambah Cabang">
                +
            </button>
        </div>

        <div class="row g-3">
            @forelse ($outlets as $outlet)
            @php $isActive = (int) $activeOutletId === (int) $outlet->id; @endphp
            <div class="col-md-4">
                <div class="card shadow-sm h-100 {{ $isActive ? 'border-dark border-2' : 'border-0' }}">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <h5 class="fw-bold mb-0">{{ $outlet->cabang }}</h5>
                                @if ($isActive)
                                <span class="badge bg-dark">Aktif</span>
                                @endif
                            </div>
                            <p class="text-muted small mb-3">
                                {{ $outlet->alamat ?: 'Alamat belum diisi.' }}
                            </p>
                        </div>

                        <form action="{{ route('owner.outlets.select', $outlet->id) }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit"
                                class="btn btn-sm w-100 {{ $isActive ? 'btn-outline-dark' : 'btn-dark' }}">
                                {{ $isActive ? 'Sedang Aktif' : 'Pilih Cabang' }}
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-secondary mb-0">
                    Belum ada cabang. Klik tombol <strong>+</strong> di kanan atas untuk menambah cabang.
                </div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Section Modul Operasional --}}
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

{{-- Modal Tambah Cabang --}}
<div class="modal fade" id="tambahCabangModal" tabindex="-1" aria-labelledby="tambahCabangModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('owner.outlets.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="tambahCabangModalLabel">Tambah Cabang Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="cabang" class="form-label">Nama Cabang</label>
                    <input type="text" class="form-control" id="cabang" name="cabang" value="{{ old('cabang') }}"
                        placeholder="Contoh: Cirebon atau Bandung" required>
                </div>
                <div class="mb-0">
                    <label for="alamat" class="form-label">Alamat (Opsional)</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="2"
                        placeholder="Alamat cabang">{{ old('alamat') }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dark">Simpan Cabang</button>
            </div>
        </form>
    </div>
</div>
@endsection