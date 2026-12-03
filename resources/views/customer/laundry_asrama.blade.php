@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div
            class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold mb-1">Informasi Laundry Asrama</h2>
                <p class="mb-0 text-light">
                    Halo, <strong>{{ Auth::user()->name }}</strong>! Berikut informasi layanan, ketersediaan mesin, dan data
                    pelanggan terbaru dari Admin.
                </p>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-outline-light">
                    &larr; Kembali ke Login
                </button>
            </form>
        </div>

        <!-- MODUL A: LAYANAN & TARIF -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Daftar Layanan & Tarif Laundry</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>ID Layanan</th>
                                <th>Kategori</th>
                                <th>Nama Layanan</th>
                                <th>Harga Reguler</th>
                                <th>Harga Express</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($layanans as $index => $layanan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $layanan->id_layanan ?? '-' }}</td>
                                    <td>{{ $layanan->kategori ?? '-' }}</td>
                                    <td class="fw-semibold">{{ $layanan->nama_layanan ?? '-' }}</td>
                                    <td>Rp {{ number_format($layanan->harga_reguler ?? 0, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($layanan->harga_express ?? 0, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-3">Belum ada daftar layanan yang diatur
                                        admin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODUL B: STATUS KETERSEDIAAN MESIN -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Status Ketersediaan Mesin Laundry</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode Mesin</th>
                                <th>Merek</th>
                                <th>Kapasitas</th>
                                <th>Status Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mesins as $index => $mesin)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $mesin->kode ?? $mesin->nama_mesin ?? '-' }}</td>
                                    <td>{{ $mesin->merek ?? $mesin->kategori->nama_kategori ?? '-' }}</td>
                                    <td>{{ $mesin->kapasitas ? $mesin->kapasitas . ' Kg' : '-' }}</td>
                                    <td>
                                        @if($mesin->status === 'Ready')
                                            <span class="badge bg-success">Ready</span>
                                        @elseif($mesin->status === 'Sedang Digunakan')
                                            <span class="badge bg-warning text-dark">Sedang Digunakan</span>
                                        @else
                                            <span class="badge bg-danger">{{ $mesin->status ?? 'Maintenance' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Belum ada data mesin dari admin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MODUL C: DATA PELANGGAN -->
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0">Daftar Pelanggan & Catatan Penanganan</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Nama Pelanggan</th>
                                <th>Alamat / Kamar</th>
                                <th>Catatan Khusus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pelanggans as $index => $p)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-semibold">{{ $p->nama ?? $p->nama_pelanggan ?? '-' }}</td>
                                    <td>{{ $p->alamat ?? '-' }}</td>
                                    <td>{{ $p->catatan_khusus ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada data pelanggan yang diinput
                                        admin.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection