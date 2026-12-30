@extends('layouts.app')

@section('title', 'Profil & Nama Peserta')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Pengaturan Akun</div>
                <h2 class="page-title">Profil &amp; Ubah Nama Peserta</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Identitas di Papan Peringkat</h3>
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="form-label">Nama Peserta</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required maxlength="255" placeholder="Masukkan nama yang tampil di peringkat" />
                                <div class="form-hint">Nama ini akan tampil di papan peringkat dan halaman hasil simulasi.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" value="{{ $user->email }}" disabled />
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Password Baru <span class="text-secondary fw-normal">(opsional)</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengganti password" />
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password baru" />
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-pill px-4">
                                <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan Profil
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Biometrik / Passkey</h3>
                    </div>
                    <div class="card-body">
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                        <p class="text-secondary small mb-3">Aktifkan sidik jari/wajah perangkat ini, login berikutnya cukup 1 klik tanpa password.</p>
                        @if ($passkeyEnabled)
                            <button type="button" id="passkey-register" class="btn btn-primary btn-pill"
                                    data-options-url="{{ route('passkey.register.options') }}"
                                    data-register-url="{{ route('passkey.register') }}">
                                Aktifkan Biometrik di Perangkat Ini
                            </button>
                            <div id="passkey-note" class="d-none"></div>
                        @else
                            <div class="alert alert-secondary mb-0">Biometrik dimatikan Admin di Pengaturan Integrasi.</div>
                        @endif

                        @if ($passkeys->isNotEmpty())
                            <div class="mt-3">
                                @foreach ($passkeys as $passkey)
                                    <div class="d-flex align-items-center justify-content-between border rounded px-3 py-2 mb-2">
                                        <span>{{ $passkey->name ?: 'Perangkat' }}
                                            <span class="text-secondary small">· sejak {{ $passkey->created_at->format('d M Y') }}{{ $passkey->last_used_at ? ' · terakhir dipakai '.$passkey->last_used_at->format('d M Y H:i') : '' }}</span>
                                        </span>
                                        <form method="POST" action="{{ route('passkey.destroy', $passkey) }}" onsubmit="return confirm('Matikan biometrik perangkat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger btn-pill">Matikan</button>
                                        </form>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if ($user->isAdmin())
                <div class="col-lg-6 mt-3 mt-lg-0">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Logo Aplikasi (Brand)</h3>
                        </div>
                        <form action="{{ route('admin.branding.logo') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="card-body">
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-lg'])
                                    <div class="small text-secondary">
                                        Logo ini tampil di <strong>halaman depan</strong>, <strong>halaman login/daftar</strong>, dan <strong>sidebar</strong>.
                                        Disarankan rasio 1:1 (kotak), format PNG/JPG/WebP transparan, maksimal 2 MB.
                                    </div>
                                </div>
                                <label class="form-label">Upload Logo Baru</label>
                                <input type="file" name="logo" class="form-control" accept="image/png,image/jpeg,image/webp" required>
                            </div>
                            <div class="card-footer d-flex justify-content-between align-items-center">
                                @if (\App\Models\Setting::getValue('site_logo'))
                                    <button type="button" class="btn btn-outline-danger btn-pill"
                                            onclick="if(confirm('Kembalikan ke ikon logo bawaan?')) document.getElementById('reset-logo-form').submit();">
                                        Hapus Logo
                                    </button>
                                @else
                                    <span></span>
                                @endif
                                <button type="submit" class="btn btn-primary btn-pill px-4">
                                    <i class="ti ti-upload me-1"></i> Simpan Logo
                                </button>
                            </div>
                        </form>
                        @if (\App\Models\Setting::getValue('site_logo'))
                            <form id="reset-logo-form" action="{{ route('admin.branding.logo.destroy') }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('js/passkey.js') }}"></script>
@endpush
@endsection
