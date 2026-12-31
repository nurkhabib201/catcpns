@extends('layouts.app')

@section('title', 'Pengaturan Integrasi')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="page-pretitle">Pengaturan Admin</div>
        <h2 class="page-title">Pengaturan Integrasi</h2>
        <div class="text-secondary small">Semua kunci dipasang di sini, bukan di .env. Secret tersimpan terenkripsi dan tidak ditampilkan lagi. Kosongkan field secret bila tidak diganti.</div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if (session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif

        <form method="POST" action="{{ route('admin.integrations.update') }}" autocomplete="off">
            @csrf
            @method('PUT')
            <div class="row row-cards">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Login Google</h3></div>
                        <div class="card-body">
                            <label class="form-label">Client ID</label>
                            <input type="text" name="google_client_id" class="form-control mb-3" value="{{ old('google_client_id', $values['google_client_id']) }}" placeholder="xxxx.apps.googleusercontent.com">
                            <label class="form-label">Client Secret {{ $secretsSet['google_client_secret'] ? '(sudah tersimpan)' : '' }}</label>
                            <input type="password" name="google_client_secret" class="form-control mb-3" value="" placeholder="{{ $secretsSet['google_client_secret'] ? '•••••••• tersimpan, kosongkan bila tidak diganti' : 'GOCSPX-...' }}" autocomplete="new-password">
                            <label class="form-label">Redirect URI (daftarkan persis di Google Cloud)</label>
                            <input type="url" name="google_redirect_uri" class="form-control" value="{{ old('google_redirect_uri', $values['google_redirect_uri']) }}">
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Cloudflare Turnstile</h3></div>
                        <div class="card-body">
                            <label class="form-label">Site Key</label>
                            <input type="text" name="turnstile_site_key" class="form-control mb-3" value="{{ old('turnstile_site_key', $values['turnstile_site_key']) }}" placeholder="0x4AAAAAAA...">
                            <label class="form-label">Secret Key {{ $secretsSet['turnstile_secret_key'] ? '(sudah tersimpan)' : '' }}</label>
                            <input type="password" name="turnstile_secret_key" class="form-control" value="" placeholder="{{ $secretsSet['turnstile_secret_key'] ? '•••••••• tersimpan, kosongkan bila tidak diganti' : '0x4AAAAAAA...' }}" autocomplete="new-password">
                            <div class="form-hint">Aktif di login, daftar, lupa password, dan donasi. Kosong = belum aktif.</div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Email / SMTP Reset Password</h3></div>
                        <div class="card-body">
                            @if ($smtpConfigured)
                                <div class="alert alert-success py-2">SMTP aktif. Link reset password dikirim lewat email ini.</div>
                            @else
                                <div class="alert alert-warning py-2">SMTP belum aktif. Email reset password belum bisa dikirim.</div>
                            @endif
                            <label class="form-label">Host SMTP</label>
                            <input type="text" name="smtp_host" class="form-control mb-3" value="{{ old('smtp_host', $values['smtp_host']) }}" placeholder="smtp.gmail.com">
                            <div class="row">
                                <div class="col-5">
                                    <label class="form-label">Port</label>
                                    <input type="number" name="smtp_port" class="form-control mb-3" min="1" max="65535" value="{{ old('smtp_port', $values['smtp_port']) }}">
                                </div>
                                <div class="col-7">
                                    <label class="form-label">Enkripsi</label>
                                    <select name="smtp_encryption" class="form-select mb-3">
                                        <option value="tls" @selected($values['smtp_encryption'] === 'tls')>TLS / STARTTLS (587)</option>
                                        <option value="ssl" @selected($values['smtp_encryption'] === 'ssl')>SSL (465)</option>
                                        <option value="none" @selected($values['smtp_encryption'] === 'none')>Tanpa enkripsi</option>
                                    </select>
                                </div>
                            </div>
                            <label class="form-label">Username SMTP</label>
                            <input type="text" name="smtp_username" class="form-control mb-3" value="{{ old('smtp_username', $values['smtp_username']) }}" placeholder="email@domainkamu" autocomplete="off">
                            <label class="form-label">Password / App Password SMTP {{ $secretsSet['smtp_password'] ? '(sudah tersimpan)' : '' }}</label>
                            <input type="password" name="smtp_password" class="form-control mb-3" value="" placeholder="{{ $secretsSet['smtp_password'] ? '•••••••• tersimpan, kosongkan bila tidak diganti' : 'App password email pengirim' }}" autocomplete="new-password">
                            <label class="form-label">Email pengirim (From)</label>
                            <input type="email" name="smtp_from_address" class="form-control mb-3" value="{{ old('smtp_from_address', $values['smtp_from_address']) }}" placeholder="no-reply@mikaylatech.web.id">
                            <label class="form-label">Nama pengirim</label>
                            <input type="text" name="smtp_from_name" class="form-control" value="{{ old('smtp_from_name', $values['smtp_from_name']) }}" placeholder="CATCPNS">
                            <div class="form-hint">Dipakai untuk link lupa password. Password SMTP terenkripsi, tidak ditampilkan lagi. Untuk Gmail pakai App Password, bukan password akun.</div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Biometrik / Passkey</h3></div>
                        <div class="card-body">
                            <label class="form-check form-switch mb-3">
                                <input type="checkbox" name="passkey_enabled" value="1" class="form-check-input" @checked($passkeyEnabled)>
                                <span class="form-check-label">Biometrik aktif (login 1 klik)</span>
                            </label>
                            <label class="form-label">RP ID (domain, tanpa https://)</label>
                            <input type="text" name="passkey_rp_id" class="form-control mb-3" value="{{ old('passkey_rp_id', $values['passkey_rp_id']) }}" placeholder="catcpns.mikaylatech.web.id">
                            <label class="form-label">Nama aplikasi</label>
                            <input type="text" name="passkey_rp_name" class="form-control" value="{{ old('passkey_rp_name', $values['passkey_rp_name']) }}" placeholder="CATCPNS">
                            <div class="form-hint">Wajib HTTPS. Tiap peserta mengaktifkan di Pengaturan Akun masing-masing.</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Sumopod QRIS Donasi</h3></div>
                        <div class="card-body">
                            <label class="form-label">Mode</label>
                            <select name="sumopod_mode" class="form-select mb-3">
                                <option value="sandbox" @selected($values['sumopod_mode'] === 'sandbox')>Sandbox (tes)</option>
                                <option value="live" @selected($values['sumopod_mode'] === 'live')>Live</option>
                            </select>
                            @foreach (['sumopod_api_key' => 'API Key', 'sumopod_webhook_token' => 'Webhook Token', 'sumopod_webhook_secret' => 'Webhook Secret (Svix, bila ada)'] as $key => $label)
                                <label class="form-label">{{ $label }} {{ $secretsSet[$key] ? '(sudah tersimpan)' : '' }}</label>
                                <input type="password" name="{{ $key }}" class="form-control mb-3" value="" placeholder="{{ $secretsSet[$key] ? '•••••••• tersimpan, kosongkan bila tidak diganti' : '' }}" autocomplete="new-password">
                            @endforeach
                            <div class="form-hint">Webhook donasi: <code>{{ $webhookUrl }}</code>. Webhook lama domain utama jangan ditimpa, pakai webhook kedua atau router pusat.</div>
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Google AdSense</h3></div>
                        <div class="card-body">
                            <label class="form-label">Client ID</label>
                            <input type="text" name="adsense_client_id" class="form-control mb-3" value="{{ old('adsense_client_id', $values['adsense_client_id']) }}" placeholder="ca-pub-...">
                            <label class="form-label">Slot iklan ujian</label>
                            <input type="text" name="adsense_exam_slot" class="form-control mb-3" value="{{ old('adsense_exam_slot', $values['adsense_exam_slot']) }}" placeholder="1234567890">
                            <label class="form-label">Iklan ujian tiap berapa soal</label>
                            <input type="number" name="adsense_ad_interval" class="form-control mb-3" min="5" max="100" value="{{ old('adsense_ad_interval', $values['adsense_ad_interval']) }}">
                            <div class="form-hint mb-3">Default 20 soal. Timer berhenti selama iklan, bisa langsung ditutup.</div>
                            @foreach (['adsense_landing_slot' => 'Slot iklan landing', 'adsense_dashboard_slot' => 'Slot iklan dashboard', 'adsense_result_slot' => 'Slot iklan hasil', 'adsense_article_slot' => 'Slot iklan artikel'] as $key => $label)
                                <label class="form-label">{{ $label }} (kosong = pakai slot ujian)</label>
                                <input type="text" name="{{ $key }}" class="form-control mb-3" value="{{ old($key, $values[$key]) }}" placeholder="1234567890">
                            @endforeach
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Donasi</h3></div>
                        <div class="card-body">
                            <label class="form-label">Link donasi manual</label>
                            <input type="url" name="donation_link" class="form-control mb-3" value="{{ old('donation_link', $values['donation_link']) }}" placeholder="https://...">
                            <label class="form-label">Pesan donasi</label>
                            <input type="text" name="donation_message" class="form-control" maxlength="300" value="{{ old('donation_message', $values['donation_message']) }}">
                        </div>
                    </div>

                    <div class="card mt-3">
                        <div class="card-header"><h3 class="card-title">Kontak Kami &amp; Peta Lokasi</h3></div>
                        <div class="card-body">
                            <label class="form-label">Alamat Kantor</label>
                            <textarea name="contact_office_address" class="form-control mb-3" rows="2" maxlength="500" placeholder="Jl. Contoh No. 123, Kota, Provinsi">{{ old('contact_office_address', $values['contact_office_address']) }}</textarea>

                            <label class="form-label">Nomor WhatsApp Kantor</label>
                            <input type="text" name="contact_whatsapp" class="form-control mb-3" maxlength="32" value="{{ old('contact_whatsapp', $values['contact_whatsapp']) }}" placeholder="6281234567890">
                            <div class="form-hint mb-3">Boleh tulis 0812... atau 62812..., otomatis diformat untuk link chat WA.</div>

                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label">Instagram (URL)</label>
                                    <input type="url" name="contact_instagram" class="form-control" value="{{ old('contact_instagram', $values['contact_instagram']) }}" placeholder="https://instagram.com/...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Facebook (URL)</label>
                                    <input type="url" name="contact_facebook" class="form-control" value="{{ old('contact_facebook', $values['contact_facebook']) }}" placeholder="https://facebook.com/...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">TikTok (URL)</label>
                                    <input type="url" name="contact_tiktok" class="form-control" value="{{ old('contact_tiktok', $values['contact_tiktok']) }}" placeholder="https://tiktok.com/@...">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">YouTube (URL)</label>
                                    <input type="url" name="contact_youtube" class="form-control" value="{{ old('contact_youtube', $values['contact_youtube']) }}" placeholder="https://youtube.com/@...">
                                </div>
                            </div>

                            <label class="form-label">Peta Embed Google Maps</label>
                            <textarea name="contact_maps_embed" class="form-control font-monospace small" rows="2" maxlength="1500" placeholder="Tempel link https://www.google.com/maps/embed?pb=... atau kode <iframe> dari Google Maps">{{ old('contact_maps_embed', $values['contact_maps_embed']) }}</textarea>
                            <div class="form-hint">Buka Google Maps → Bagikan → Sematkan peta → salin HTML atau URL <code>src</code>-nya ke sini.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-3 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Semua</button>
            </div>
        </form>
    </div>
</div>
@endsection
