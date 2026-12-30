@extends('layouts.app')

@section('title', 'Pengaturan Google OAuth')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Pengaturan Autentikasi</div>
                <h2 class="page-title">Google OAuth (Daftar &amp; Masuk dengan Google)</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row row-cards">
            <div class="col-lg-7">
                <form action="{{ route('admin.google.update') }}" method="POST" class="card">
                    @csrf
                    @method('PUT')
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-brand-google me-2 text-primary"></i>Kredensial Google Cloud Console</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Google Client ID</label>
                            <input type="text" name="google_client_id" class="form-control" value="{{ $config['client_id'] }}" placeholder="xxxx.apps.googleusercontent.com" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Google Client Secret</label>
                            <input type="password" name="google_client_secret" class="form-control" value="{{ $config['client_secret'] }}" placeholder="GOCSPX-..." />
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Authorized Redirect URI (Otomatis Sesuai URL Aktif)</label>
                            <div class="input-group">
                                <input type="url" name="google_redirect_uri" id="google-redirect-uri" class="form-control font-monospace small" value="{{ url('/auth/google/callback') }}" readonly />
                                <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('google-redirect-uri').value)">
                                    <i class="ti ti-copy"></i>
                                </button>
                            </div>
                            <div class="form-hint">
                                Pastikan URI di atas <strong>sama persis</strong> dengan yang Anda daftarkan di Google Cloud Console → <em>Authorized redirect URIs</em>.
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-pill px-4">
                            <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan Google OAuth
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Status Integrasi</h3>
                    </div>
                    <div class="card-body">
                        @if (filled($config['client_id']) && filled($config['client_secret']))
                            <div class="alert alert-success mb-0">
                                <strong><i class="ti ti-circle-check me-1"></i> Aktif!</strong> Tombol <em>Daftar / Masuk dengan Google</em> siap digunakan oleh peserta tanpa perlu edit file <code>.env</code>.
                            </div>
                        @else
                            <div class="alert alert-warning mb-0">
                                <strong><i class="ti ti-alert-triangle me-1"></i> Belum Diisi.</strong> Masukkan Client ID &amp; Client Secret di sebelah kiri agar login Google aktif.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
