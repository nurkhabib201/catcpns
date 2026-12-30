@extends('layouts.guest')

@section('title', 'Masuk — CATCPNS')
@section('body_class', 'd-flex flex-column gz-auth')

@section('content')
<div class="page page-center min-vh-100">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="{{ route('landing') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                <span class="avatar bg-primary text-white rounded">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                </span>
                <span class="h2 mb-0 fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
            </a>
        </div>

        <div class="card card-md shadow-sm">
            <div class="card-body">
                <h2 class="h2 text-center fw-bold mb-3">Masuk, lanjut latihan</h2>

                <a href="{{ route('auth.google') }}" class="btn-google-navy w-100 text-decoration-none mb-3">
                    <span class="google-icon-box">
                        <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                            <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                            <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                        </svg>
                    </span>
                    <span>Masuk dengan Google</span>
                </a>

                <div class="hr-text my-3">atau masuk dengan email</div>

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required autofocus />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input type="checkbox" name="remember" class="form-check-input" />
                            <span class="form-check-label">Ingat saya di perangkat ini</span>
                        </label>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-login me-1"></i> Masuk
                        </button>
                    </div>
                </form>

                @if (app()->environment('local'))
                <div class="alert alert-info mt-4 mb-0 small">
                    <div class="fw-bold mb-1">Akun Demo Latihan:</div>
                    <div><strong>Peserta:</strong> <code>peserta@simulasicpns.test</code> / <code>password</code></div>
                    <div><strong>Admin:</strong> <code>admin@simulasicpns.test</code> / <code>password</code></div>
                </div>
                @endif
            </div>
        </div>

        <div class="text-center text-secondary mt-3">
            Belum punya akun? <a href="{{ route('register') }}" class="fw-medium">Daftar Gratis</a>
        </div>
    </div>
</div>
@endsection
