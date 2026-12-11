@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white py-3">
                    <div class="small text-uppercase text-secondary fw-semibold">Restricted Access</div>
                    <h4 class="fw-bold mb-0">Founder Control Panel</h4>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-4">
                        Masuk khusus menggunakan kredensial akun <strong>Founder</strong> untuk mengelola platform.
                    </p>

                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <form method="POST" action="{{ route('founder.login.submit') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email Founder</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" placeholder="founder@laundryuk.test" required
                                autofocus>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">Password</label>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password"
                                placeholder="Masukkan password..." required>
                        </div>

                        <button type="submit" class="btn btn-dark w-100 py-2 fw-semibold">
                            Masuk ke Founder Panel
                        </button>
                    </form>

                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="{{ route('login') }}" class="text-decoration-none small text-muted">
                            &larr; Kembali ke Login Operasional (Owner / Staff)
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection