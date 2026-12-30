@extends('layouts.app')

@section('title', 'Payment Gateway SumoPod')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Integrasi Pembayaran</div>
                <h2 class="page-title">Pengaturan Payment Gateway — SumoPod.com</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('admin.transactions') }}" class="btn btn-outline-primary">
                    <i class="ti ti-receipt me-1"></i> Lihat Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row row-cards">
            <div class="col-lg-7">
                <form action="{{ route('admin.payment.update') }}" method="POST" class="card">
                    @csrf
                    @method('PUT')
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-credit-card me-2 text-primary"></i>Kredensial &amp; Base URL SumoPod</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="sumopod_enabled" value="1" {{ $config['enabled'] === '1' ? 'checked' : '' }} />
                                <span class="form-check-label fw-medium">Aktifkan Pembayaran SumoPod (QRIS)</span>
                            </label>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label">Mode Environment</label>
                                <select name="sumopod_mode" class="form-select">
                                    <option value="sandbox" {{ $config['mode'] === 'sandbox' ? 'selected' : '' }}>Sandbox (Uji Coba)</option>
                                    <option value="production" {{ $config['mode'] === 'production' ? 'selected' : '' }}>Production (Live)</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Base URL API SumoPod</label>
                                <input type="url" name="sumopod_base_url" class="form-control" value="{{ $config['base_url'] }}" placeholder="https://api.sumopod.com" required />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Merchant ID</label>
                            <input type="text" name="sumopod_merchant_id" class="form-control" value="{{ $config['merchant_id'] }}" placeholder="Masukkan Merchant ID dari dashboard sumopod.com" />
                        </div>

                        <div class="mb-3">
                            <label class="form-label">API Key / Secret Key</label>
                            <input type="password" name="sumopod_api_key" class="form-control" value="{{ $config['api_key'] }}" placeholder="Masukkan API Key SumoPod" />
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Webhook Secret / Signature Key</label>
                            <input type="text" name="sumopod_webhook_secret" class="form-control" value="{{ $config['webhook_secret'] }}" placeholder="Opsional — untuk verifikasi HMAC SHA256 webhook" />
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-pill px-4">
                            <i class="ti ti-device-floppy me-1"></i> Simpan Pengaturan
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-webhook me-2 text-teal"></i>Endpoint Webhook &amp; Callback</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-secondary small">
                            Salin URL di bawah ini ke pengaturan Webhook / Callback di dashboard <strong>sumopod.com</strong>:
                        </p>

                        <div class="mb-3">
                            <label class="form-label small fw-bold">Webhook URL (POST)</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace small" id="webhook-url" value="{{ $config['webhook_url'] }}" readonly />
                                <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('webhook-url').value)">
                                    <i class="ti ti-copy"></i>
                                </button>
                            </div>
                            <div class="form-hint">Header verifikasi: <code>X-Sumopod-Signature</code> (HMAC-SHA256) atau <code>X-Webhook-Secret</code>.</div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-bold">Callback / Return URL (GET)</label>
                            <div class="input-group">
                                <input type="text" class="form-control font-monospace small" id="callback-url" value="{{ $config['callback_url'] }}" readonly />
                                <button type="button" class="btn btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('callback-url').value)">
                                    <i class="ti ti-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
