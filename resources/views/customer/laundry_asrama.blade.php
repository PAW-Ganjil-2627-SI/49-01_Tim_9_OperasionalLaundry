@extends('layouts.app')

@section('content')
@php
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

$getDynamicColumns = function (string $table, array $exclude = []): array {
if (!Schema::hasTable($table)) {
return [];
}

$ignored = array_merge(['id', 'created_at', 'updated_at', 'deleted_at', 'password'], $exclude);
$cols = ['no' => 'No'];

foreach (Schema::getColumnListing($table) as $col) {
if (in_array($col, $ignored, true)) {
continue;
}

$cols[$col] = Str::of($col)->replace('_', ' ')->title()->toString();
}

return $cols;
};

$kolomLayanan = $getDynamicColumns('layanan_tarif', ['jenis_layanan_id']);
$kolomMesin = $getDynamicColumns('mesin_peralatan', ['kategori_id']);
$kolomPelanggan = $getDynamicColumns('data_pelanggan');
@endphp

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
                            @foreach ($kolomLayanan as $label)
                            <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($layanan as $index => $itemLayanan)
                        <tr>
                            @foreach ($kolomLayanan as $field => $label)
                            @if ($field === 'no')
                            <td>{{ $index + 1 }}</td>
                            @elseif (Str::contains($field, 'harga'))
                            <td>Rp {{ number_format((float) (data_get($itemLayanan, $field) ?? 0), 0, ',', '.') }}</td>
                            @else
                            <td>{{ data_get($itemLayanan, $field) ?? '-' }}</td>
                            @endif
                            @endforeach
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ max(count($kolomLayanan), 1) }}" class="text-center text-muted py-3">
                                Belum ada daftar layanan yang diatur admin.
                            </td>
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
                            @foreach ($kolomMesin as $label)
                            <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mesin as $index => $itemMesin)
                        <tr>
                            @foreach ($kolomMesin as $field => $label)
                            @if ($field === 'no')
                            <td>{{ $index + 1 }}</td>
                            @elseif ($field === 'status')
                            <td>
                                @if($itemMesin->status === 'Ready')
                                <span class="badge bg-success">Ready</span>
                                @elseif($itemMesin->status === 'Sedang Digunakan')
                                <span class="badge bg-warning text-dark">Sedang Digunakan</span>
                                @else
                                <span class="badge bg-danger">{{ $itemMesin->status ?? 'Maintenance' }}</span>
                                @endif
                            </td>
                            @elseif ($field === 'kapasitas')
                            <td>{{ $itemMesin->kapasitas ? $itemMesin->kapasitas . ' Kg' : '-' }}</td>
                            @else
                            <td>{{ data_get($itemMesin, $field) ?? '-' }}</td>
                            @endif
                            @endforeach
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ max(count($kolomMesin), 1) }}" class="text-center text-muted py-3">
                                Belum ada data mesin dari admin.
                            </td>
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
                            @foreach ($kolomPelanggan as $label)
                            <th>{{ $label }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggan as $index => $p)
                        <tr>
                            @foreach ($kolomPelanggan as $field => $label)
                            @if ($field === 'no')
                            <td>{{ $index + 1 }}</td>
                            @else
                            <td>{{ data_get($p, $field) ?? '-' }}</td>
                            @endif
                            @endforeach
                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ max(count($kolomPelanggan), 1) }}" class="text-center text-muted py-3">
                                Belum ada data pelanggan yang diinput admin.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection