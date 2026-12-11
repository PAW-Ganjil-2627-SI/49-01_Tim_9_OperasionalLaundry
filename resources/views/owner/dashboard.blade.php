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
    $hasActiveOutlet = $outlets->isNotEmpty() && !empty($activeOutletId);
    $modulLabels = [
    'modul_a' => 'Modul A — Layanan & Tarif (CRUD)',
    'modul_b' => 'Modul B — Mesin & Peralatan (CRUD)',
    'modul_c' => 'Modul C — Data Pelanggan (CRUD)',
    ];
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
                <small class="text-muted">Pilih cabang yang sedang dikelola, atur staff, atau tambah cabang baru</small>
            </div>
            <button type="button" class="btn btn-dark fw-bold" data-bs-toggle="modal"
                data-bs-target="#tambahCabangModal" title="Tambah Cabang">
                +
            </button>
        </div>

        <div class="row g-3">
            @forelse ($outlets as $outlet)
            @php
            $isActive = (int) $activeOutletId === (int) $outlet->id;
            $cabangStaff = $outlet->staff ?? collect();
            @endphp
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
                            <p class="text-muted small mb-2">
                                {{ $outlet->alamat ?: 'Alamat belum diisi.' }}
                            </p>
                            <div class="small text-secondary mb-3">
                                Staff terdaftar: <strong>{{ $cabangStaff->count() }}</strong>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <form action="{{ route('owner.outlets.select', $outlet->id) }}" method="POST"
                                class="flex-grow-1 m-0">
                                @csrf
                                <button type="submit"
                                    class="btn btn-sm w-100 {{ $isActive ? 'btn-outline-dark' : 'btn-dark' }}">
                                    {{ $isActive ? 'Sedang Aktif' : 'Pilih Cabang' }}
                                </button>
                            </form>

                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal"
                                data-bs-target="#configureCabangModal-{{ $outlet->id }}">
                                Configure
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modal Configure Cabang & Kelola Staff --}}
            <div class="modal fade" id="configureCabangModal-{{ $outlet->id }}" tabindex="-1"
                aria-labelledby="configureCabangModalLabel-{{ $outlet->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h5 class="modal-title fw-bold mb-0" id="configureCabangModalLabel-{{ $outlet->id }}">
                                    Configure Cabang: {{ $outlet->cabang }}
                                </h5>
                                <small class="text-muted">Kelola akun staff & akses modul CRUD cabang ini</small>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            {{-- Form Tambah Staff --}}
                            <form action="{{ route('owner.outlets.staff.store', $outlet->id) }}" method="POST"
                                class="mb-4">
                                @csrf
                                <h6 class="fw-bold mb-3">Tambah Akun Staff</h6>

                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <label for="staff-name-{{ $outlet->id }}" class="form-label">Nama Staff</label>
                                        <input type="text" class="form-control" id="staff-name-{{ $outlet->id }}"
                                            name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso"
                                            required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="staff-email-{{ $outlet->id }}" class="form-label">Email
                                            Staff</label>
                                        <input type="email" class="form-control" id="staff-email-{{ $outlet->id }}"
                                            name="email" value="{{ old('email') }}" placeholder="staff@laundryuk.test"
                                            required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="staff-password-{{ $outlet->id }}" class="form-label">Password
                                            Awal</label>
                                        <input type="password" class="form-control"
                                            id="staff-password-{{ $outlet->id }}" name="password"
                                            placeholder="Minimal 8 karakter" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label d-block">Akses Modul (Sudah Mencakup CRUD)</label>
                                    @foreach ($modulLabels as $modulKey => $modulText)
                                    <div class="form-check mb-1">
                                        <input class="form-check-input" type="radio" name="modul"
                                            id="modul-{{ $outlet->id }}-{{ $modulKey }}" value="{{ $modulKey }}"
                                            {{ $loop->first ? 'checked' : '' }} required>
                                        <label class="form-check-label" for="modul-{{ $outlet->id }}-{{ $modulKey }}">
                                            {{ $modulText }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>

                                <button type="submit" class="btn btn-dark btn-sm">
                                    + Tambah Staff ke {{ $outlet->cabang }}
                                </button>
                            </form>

                            <hr>

                            {{-- Daftar Staff Cabang --}}
                            <h6 class="fw-bold mb-3">Daftar Staff Cabang ({{ $cabangStaff->count() }})</h6>
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Modul CRUD</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($cabangStaff as $staff)
                                        <tr>
                                            <td class="fw-semibold">{{ $staff->name }}</td>
                                            <td>{{ $staff->email }}</td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ $modulLabels[$staff->modul] ?? $staff->modul }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <form
                                                    action="{{ route('owner.outlets.staff.destroy', [$outlet->id, $staff->id]) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Hapus akun staff {{ $staff->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-3">
                                                Belum ada staff di cabang ini.
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <hr>

                            {{-- Zona Bahaya: Hapus Cabang & Seluruh Data Terkait --}}
                            <div class="p-3 border border-danger rounded-3 bg-light">
                                <h6 class="fw-bold text-danger mb-1">Hapus Cabang {{ $outlet->cabang }}</h6>
                                <p class="small text-muted mb-3">
                                    Menghapus cabang ini juga akan menghapus seluruh akun staff
                                    ({{ $cabangStaff->count() }}) serta data layanan, pelanggan, mesin, dan order yang
                                    terikat ke cabang ini.
                                </p>
                                <form action="{{ route('owner.outlets.destroy', $outlet->id) }}" method="POST"
                                    class="m-0"
                                    onsubmit="return confirm('Yakin ingin menghapus cabang {{ $outlet->cabang }} beserta seluruh staff dan data terkaitnya? Tindakan ini tidak bisa dibatalkan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                        Hapus Cabang &amp; Data Terkait
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary btn-sm"
                                data-bs-dismiss="modal">Tutup</button>
                        </div>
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
                    @if ($hasActiveOutlet)
                    <a href="{{ route('layanan-tarif.index') }}" class="btn btn-dark mt-3">Kelola Layanan</a>
                    @else
                    <button type="button" class="btn btn-dark mt-3" data-bs-toggle="modal"
                        data-bs-target="#guardCabangModal">
                        Kelola Layanan
                    </button>
                    @endif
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
                    @if ($hasActiveOutlet)
                    <a href="{{ route('mesin-peralatan.index') }}" class="btn btn-dark mt-3">Kelola Mesin</a>
                    @else
                    <button type="button" class="btn btn-dark mt-3" data-bs-toggle="modal"
                        data-bs-target="#guardCabangModal">
                        Kelola Mesin
                    </button>
                    @endif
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
                    @if ($hasActiveOutlet)
                    <a href="{{ route('data-pelanggan.index') }}" class="btn btn-dark mt-3">Kelola Pelanggan</a>
                    @else
                    <button type="button" class="btn btn-dark mt-3" data-bs-toggle="modal"
                        data-bs-target="#guardCabangModal">
                        Kelola Pelanggan
                    </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Guard: Belum Ada Cabang / Cabang Aktif --}}
<div class="modal fade" id="guardCabangModal" tabindex="-1" aria-labelledby="guardCabangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="guardCabangModalLabel">Cabang Belum Dipilih</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @if ($outlets->isEmpty())
                <p class="mb-0">
                    Kamu belum punya cabang terdaftar. Tambahkan cabang terlebih dahulu sebelum mengelola layanan,
                    mesin, atau data pelanggan.
                </p>
                @else
                <p class="mb-0">
                    Silakan pilih atau aktifkan salah satu cabang terlebih dahulu sebelum membuka modul operasional.
                </p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                @if ($outlets->isEmpty())
                <button type="button" class="btn btn-dark" data-bs-dismiss="modal" data-bs-toggle="modal"
                    data-bs-target="#tambahCabangModal">
                    + Tambah Cabang
                </button>
                @endif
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