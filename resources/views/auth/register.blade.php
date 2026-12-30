@extends('layouts.guest')

@section('title', 'Daftar Gratis — CATCPNS')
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
                <h2 class="h2 text-center fw-bold mb-3">Buat akun</h2>

                @include('partials.google-button', ['label' => 'Daftar dengan Google'])

                <p class="text-center text-secondary small mb-3">
                    Dengan mendaftar, kamu menyetujui <a href="{{ route('landing') }}#alur">Syarat &amp; Ketentuan</a> dan <a href="{{ route('landing') }}#alur">Kebijakan Privasi</a>.
                </p>

                <div class="hr-text my-3">atau daftar dengan email</div>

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

                <form action="{{ route('register.post') }}" method="POST" autocomplete="off">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required autofocus />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="nama@email.com" value="{{ old('email') }}" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Minimal 6 karakter" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required />
                    </div>
                    @include('partials.turnstile')
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-user-plus me-1"></i> Daftar &amp; Mulai Latihan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center text-secondary mt-3">
            Sudah punya akun? <a href="{{ route('login') }}" class="fw-medium">Masuk di sini</a>
        </div>
    </div>
</div>
@endsection
