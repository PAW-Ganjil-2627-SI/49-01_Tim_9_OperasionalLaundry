@extends('layouts.app')

@section('content')
@php
$daftarOutlet = \App\Models\User::where('role', 'owner')->get();
$totalStaff = \App\Models\User::where('role', 'staff')->count();
@endphp

<div class="container py-4">
    <div
        class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Founder</h2>
            <p class="mb-0 text-light">
                Halo, <strong>{{ Auth::user()->name }}</strong>! Ringkasan outlet yang menggunakan layanan SaaS.
            </p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light">
                &larr; Kembali ke Login
            </button>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Outlet Terdaftar</div>
                    <h3 class="fw-bold mb-0">{{ $daftarOutlet->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Akun Staff</div>
                    <h3 class="fw-bold mb-0">{{ $totalStaff }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Outlet Pengguna Sistem</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Outlet</th>
                            <th>Nama Owner</th>
                            <th>Email Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarOutlet as $index => $owner)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $owner->nama_outlet ?? '-' }}</td>
                            <td>{{ $owner->name }}</td>
                            <td>{{ $owner->email }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada outlet yang terdaftar.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection@extends('layouts.app')

@section('content')
@php
$daftarOutlet = \App\Models\User::where('role', 'owner')->get();
$totalStaff = \App\Models\User::where('role', 'staff')->count();
@endphp

<div class="container py-4">
    <div
        class="p-4 mb-4 rounded-3 bg-dark text-white d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h2 class="fw-bold mb-1">Dashboard Founder</h2>
            <p class="mb-0 text-light">
                Halo, <strong>{{ Auth::user()->name }}</strong>! Ringkasan outlet yang menggunakan layanan SaaS.
            </p>
        </div>
        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="btn btn-outline-light">
                &larr; Kembali ke Login
            </button>
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Outlet Terdaftar</div>
                    <h3 class="fw-bold mb-0">{{ $daftarOutlet->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="text-muted small">Total Akun Staff</div>
                    <h3 class="fw-bold mb-0">{{ $totalStaff }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Daftar Outlet Pengguna Sistem</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Outlet</th>
                            <th>Nama Owner</th>
                            <th>Email Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($daftarOutlet as $index => $owner)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $owner->nama_outlet ?? '-' }}</td>
                            <td>{{ $owner->name }}</td>
                            <td>{{ $owner->email }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">
                                Belum ada outlet yang terdaftar.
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