@extends('layouts.app')

@section('content')
    <div class="container" style="max-width: 1000px;">

        {{-- Banner Header --}}
        <header
            class="p-4 mb-4 bg-primary text-white rounded-3 shadow-sm d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">Sistem Operasional Laundry</h1>
                <p class="mb-0 text-white-50">Modul Layanan & Tarif (Individu A)</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light">
                &larr; Kembali ke Dashboard
            </a>
        </header>

        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="alert alert-dark alert-dismissible fade show border-dark" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Card Utama: Header + Tombol (+) & Tabel Daftar Layanan --}}
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center pb-3 border-bottom mb-3">
                    <h2 class="h5 text-primary mb-0">Daftar Layanan & Tarif</h2>

                    <button type="button" class="btn btn-primary fw-bold d-flex align-items-center gap-2"
                        data-bs-toggle="modal" data-bs-target="#modalLayanan">
                        <span class="fs-5 lh-1">+</span>
                        <span>Tambah Layanan</span>
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>ID Layanan</th>
                                <th>Kategori</th>
                                <th>Nama Layanan</th>
                                <th>Harga Reguler</th>
                                <th>Harga Express</th>
                                <th class="text-center" style="width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data_layanan as $row)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="fw-semibold">{{ $row->id_layanan }}</td>
                                    <td>{{ $row->kategori }}</td>
                                    <td>{{ $row->nama_layanan }}</td>
                                    <td>Rp {{ number_format($row->harga_reguler, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($row->harga_express, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <a href="{{ route('layanan.edit', $row->id_layanan) }}"
                                            class="btn btn-warning btn-sm fw-bold px-2 py-1">
                                            Edit
                                        </a>
                                        <form action="{{ route('layanan.destroy', $row->id_layanan) }}" method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus data layanan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm fw-bold px-2 py-1">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">Belum ada data layanan & tarif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

    {{-- Pop-up Modal: Form Tambah / Edit Layanan --}}
    <div class="modal fade" id="modalLayanan" tabindex="-1" aria-labelledby="modalLayananLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-dark rounded-3">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title mb-0" id="modalLayananLabel">
                        {{ $edit_data ? 'Edit Data Layanan' : 'Tambah Layanan Baru' }}
                    </h5>

                    @if ($edit_data)
                        <a href="{{ route('layanan.index') }}" class="btn-close btn-close-white" aria-label="Close"></a>
                    @else
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    @endif
                </div>

                <form action="{{ $edit_data ? route('layanan.update', $edit_data->id_layanan) : route('layanan.store') }}"
                    method="POST">
                    @csrf
                    @if ($edit_data)
                        @method('PUT')
                    @endif

                    <div class="modal-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger py-2">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="mb-3">
                            <label class="form-label fw-bold">ID Layanan:</label>
                            {{-- Atribut readonly dihapus agar ID bisa diubah/diperbaiki jika typo --}}
                            <input type="text" name="id_layanan" class="form-control" placeholder="Contoh: LAY-01"
                                value="{{ old('id_layanan', $edit_data->id_layanan ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori:</label>
                            <select name="kategori" class="form-select" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Kiloan" {{ old('kategori', $edit_data->kategori ?? '') == 'Kiloan' ? 'selected' : '' }}>Kiloan</option>
                                <option value="Satuan" {{ old('kategori', $edit_data->kategori ?? '') == 'Satuan' ? 'selected' : '' }}>Satuan</option>
                                <option value="Express" {{ old('kategori', $edit_data->kategori ?? '') == 'Express' ? 'selected' : '' }}>Express</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Layanan:</label>
                            <input type="text" name="nama_layanan" class="form-control" placeholder="Contoh: Cuci + Setrika"
                                value="{{ old('nama_layanan', $edit_data->nama_layanan ?? '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Harga Reguler (Rp):</label>
                            <input type="number" name="harga_reguler" min="0" class="form-control"
                                placeholder="Contoh: 6000"
                                value="{{ old('harga_reguler', $edit_data->harga_reguler ?? '') }}" required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label fw-bold">Harga Express (Rp):</label>
                            <input type="number" name="harga_express" min="0" class="form-control"
                                placeholder="Contoh: 9000"
                                value="{{ old('harga_express', $edit_data->harga_express ?? '') }}" required>
                        </div>
                    </div>

                    <div class="modal-footer border-top">
                        @if ($edit_data)
                            <a href="{{ route('layanan.index') }}" class="btn btn-outline-dark fw-bold px-3">Batal</a>
                        @else
                            <button type="button" class="btn btn-outline-dark fw-bold px-3"
                                data-bs-dismiss="modal">Batal</button>
                        @endif

                        <button type="submit" class="btn btn-success fw-bold px-4">
                            {{ $edit_data ? 'Update Layanan' : 'Simpan Layanan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Otomatis buka pop-up saat tombol Edit diklik atau saat validasi error --}}
    @if ($edit_data || $errors->any())
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var modalLayanan = new bootstrap.Modal(document.getElementById('modalLayanan'));
                modalLayanan.show();
            });
        </script>
    @endif
@endsection