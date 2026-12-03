@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-dark text-white text-center fw-bold py-3">
                        Login Sistem Operasional Laundry
                    </div>

                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-semibold d-block text-center mb-2">Isi Cepat Akun Demo</label>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <button type="button" id="btn-pelanggan" class="btn btn-dark w-100 fw-semibold"
                                            onclick="pilihAkun('pelanggan')">
                                            Pelanggan
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button type="button" id="btn-admin" class="btn btn-outline-dark w-100 fw-semibold"
                                            onclick="pilihAkun('admin')">
                                            Admin
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email', 'pelanggan@laundry.com') }}"
                                    placeholder="Masukkan email..." required autofocus>
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    placeholder="Masukkan password..." required>
                                @error('password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark fw-bold py-2">Masuk</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function pilihAkun(tipe) {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const btnPelanggan = document.getElementById('btn-pelanggan');
            const btnAdmin = document.getElementById('btn-admin');

            if (tipe === 'pelanggan') {
                emailInput.value = 'pelanggan@laundry.com';
                btnPelanggan.className = 'btn btn-dark w-100 fw-semibold';
                btnAdmin.className = 'btn btn-outline-dark w-100 fw-semibold';
            } else {
                emailInput.value = 'admin@laundry.com';
                btnAdmin.className = 'btn btn-dark w-100 fw-semibold';
                btnPelanggan.className = 'btn btn-outline-dark w-100 fw-semibold';
            }

            passwordInput.value = '';
            emailInput.focus();
        }
    </script>
@endsection