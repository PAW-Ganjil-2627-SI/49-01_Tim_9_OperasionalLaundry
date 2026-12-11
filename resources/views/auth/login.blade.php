@extends('layouts.app')

@section('content')
@php
$activePortal = old('login_portal', 'owner');
@endphp

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white text-center fw-bold py-3">
                    Login Sistem Operasional Laundry
                </div>

                <div class="card-body p-4">
                    <!-- PILIHAN PORTAL: OWNER VS STAFF -->
                    <ul class="nav nav-pills nav-fill bg-light p-1 rounded mb-3" id="portalTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold {{ $activePortal === 'owner' ? 'active' : '' }}"
                                id="tab-owner" type="button" role="tab" data-portal="owner"
                                aria-selected="{{ $activePortal === 'owner' ? 'true' : 'false' }}">
                                Owner
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-semibold {{ $activePortal === 'staff' ? 'active' : '' }}"
                                id="tab-staff" type="button" role="tab" data-portal="staff"
                                aria-selected="{{ $activePortal === 'staff' ? 'true' : 'false' }}">
                                Staff
                            </button>
                        </li>
                    </ul>

                    <div class="alert alert-light border small text-muted py-2 px-3 mb-3" id="portalHint">
                        @if ($activePortal === 'staff')
                        Masuk menggunakan akun <strong>Staff</strong> untuk mengakses modul operasional yang ditugaskan.
                        @else
                        Masuk menggunakan akun <strong>Owner</strong> untuk mengelola operasional outlet.
                        @endif
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <input type="hidden" name="login_portal" id="loginPortalInput" value="{{ $activePortal }}">

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}"
                                placeholder="{{ $activePortal === 'staff' ? 'staff@laundry.com' : 'owner@laundry.com' }}"
                                required autofocus>
                            @error('email')
                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>

                            <div class="input-group">
                                <input id="password" type="password"
                                    class="form-control @error('password') is-invalid @enderror" name="password"
                                    placeholder="Masukkan password..." required>
                                <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                    aria-label="Tampilkan password">
                                    <i id="eyeIcon" class="fa-solid fa-eye"></i>
                                </button>
                            </div>

                            @error('password')
                            <span class="invalid-feedback d-block"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark fw-bold py-2" id="submitBtn">
                                {{ $activePortal === 'staff' ? 'Masuk sebagai Staff' : 'Masuk sebagai Owner' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const portalButtons = document.querySelectorAll('#portalTabs [data-portal]');
    const portalInput = document.getElementById('loginPortalInput');
    const portalHint = document.getElementById('portalHint');
    const emailInput = document.getElementById('email');
    const submitBtn = document.getElementById('submitBtn');

    function setPortal(portal) {
        const isStaff = portal === 'staff';
        portalInput.value = isStaff ? 'staff' : 'owner';

        portalButtons.forEach(btn => {
            const active = btn.getAttribute('data-portal') === portalInput.value;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        if (isStaff) {
            portalHint.innerHTML =
                'Masuk menggunakan akun <strong>Staff</strong> untuk mengakses modul operasional yang ditugaskan.';
            emailInput.placeholder = 'staff@laundry.com';
            submitBtn.textContent = 'Masuk sebagai Staff';
        } else {
            portalHint.innerHTML =
                'Masuk menggunakan akun <strong>Owner</strong> untuk mengelola operasional outlet.';
            emailInput.placeholder = 'owner@laundry.com';
            submitBtn.textContent = 'Masuk sebagai Owner';
        }
    }

    portalButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            setPortal(this.getAttribute('data-portal'));
        });
    });

    const togglePasswordBtn = document.getElementById('togglePassword');
    if (togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');
            const isPassword = passwordInput.type === 'password';

            passwordInput.type = isPassword ? 'text' : 'password';

            eyeIcon.classList.toggle('fa-eye', !isPassword);
            eyeIcon.classList.toggle('fa-eye-slash', isPassword);
            this.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        });
    }
});
</script>
@endsection