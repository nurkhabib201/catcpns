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

                @include('partials.google-button', ['label' => 'Masuk dengan Google'])

                @if (\App\Support\AppSettings::passkeyEnabled())
                    <button type="button" id="passkey-login" class="btn btn-outline-primary w-100 mb-3"
                            data-options-url="{{ route('passkey.login.options') }}"
                            data-login-url="{{ route('passkey.login') }}">
                        Masuk dengan Biometrik (1 klik)
                    </button>
                    <div id="passkey-note" class="d-none"></div>
                @endif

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
                    @include('partials.turnstile')
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="ti ti-login me-1"></i> Masuk
                        </button>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('password.request') }}" class="small">Lupa password?</a>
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
@push('scripts')
    <script src="{{ asset('js/passkey.js') }}"></script>
@endpush
@endsection
