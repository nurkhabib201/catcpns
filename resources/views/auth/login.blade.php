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
                    @if (\App\Support\AppSettings::passkeyEnabled())
                        <div class="passkey-login-wrap">
                            <button type="button" id="passkey-login" class="passkey-login-btn"
                                    data-options-url="{{ route('passkey.login.options') }}"
                                    data-login-url="{{ route('passkey.login') }}"
                                    aria-label="Masuk Biometrik">
                                <svg class="passkey-fingerprint" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 5a7 7 0 0 1 7 7c0 2.2-.3 4.3-1 6"/>
                                    <path d="M5 12a7 7 0 0 1 2-4.9"/>
                                    <path d="M5.2 14.5c-.1 2-.5 3.8-1.2 5.3"/>
                                    <path d="M12 8.5A3.5 3.5 0 0 1 15.5 12c0 2.4-.3 4.7-1 6.8"/>
                                    <path d="M8.5 12c0 3-.4 5.6-1.3 7.8"/>
                                    <path d="M12 12v3.2c0 1.8-.2 3.4-.7 5"/>
                                </svg>
                                <span class="passkey-login-label">Masuk Biometrik</span>
                            </button>
                            <div id="passkey-note" class="d-none"></div>
                        </div>
                    @endif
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
