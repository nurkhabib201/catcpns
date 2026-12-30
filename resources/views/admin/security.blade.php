@extends('layouts.app')

@section('title', 'Security Advisor & Anti-DDoS')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Keamanan &amp; Proteksi Server</div>
                <h2 class="page-title"><i class="ti ti-shield-lock text-primary me-2"></i>Security Advisor Dashboard</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        {{-- Skor Keamanan & Konfigurasi Shield --}}
        <div class="row row-cards mb-4">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-status-top bg-{{ $securityScore >= 80 ? 'success' : 'warning' }}"></div>
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="text-secondary small mb-1">Skor Kesehatan Keamanan</div>
                        <div class="display-3 fw-bold tabular-nums text-{{ $securityScore >= 80 ? 'success' : 'warning' }}">
                            {{ $securityScore }}%
                        </div>
                        <div class="progress progress-sm my-3">
                            <div class="progress-bar bg-{{ $securityScore >= 80 ? 'success' : 'warning' }}" style="width: {{ $securityScore }}%"></div>
                        </div>
                        <div class="small text-secondary">
                            {{ $blockedIps->count() }} IP diblokir • {{ $logs->count() }} log percobaan serangan
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <form action="{{ route('admin.security.update') }}" method="POST" class="card h-100">
                    @csrf
                    @method('PUT')
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-shield-check me-2 text-teal"></i>Konfigurasi Security Shield Aktif</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="sec_ddos_enabled" value="1" {{ $ddosEnabled ? 'checked' : '' }} />
                                    <span class="form-check-label fw-medium">Aktifkan Anti-DDoS (Rate Limiter)</span>
                                </label>
                                <div class="text-secondary small mt-1">Blokir sementara IP yang membanjiri server.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="sec_waf_enabled" value="1" {{ $wafEnabled ? 'checked' : '' }} />
                                    <span class="form-check-label fw-medium">Aktifkan WAF (Anti-SQLi, XSS &amp; Probe)</span>
                                </label>
                                <div class="text-secondary small mt-1">Blokir otomatis pola serangan &amp; scan file sensitif.</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Batas Request Anti-DDoS (per menit / IP)</label>
                                <input type="number" min="30" max="1000" name="sec_ddos_limit" class="form-control" value="{{ $ddosLimit }}" required />
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-pill px-4">Simpan Pengaturan Shield</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Checklist Security Advisor --}}
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title"><i class="ti ti-checklist me-2 text-primary"></i>Audit Keamanan (Anti-DDoS, CSRF, WAF, Anti-Ransomware)</h3>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($checks as $check)
                    <div class="list-group-item d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="fw-semibold">{{ $check['name'] }}</div>
                            <div class="small text-secondary">{{ $check['desc'] }}</div>
                        </div>
                        @if ($check['status'])
                            <span class="badge bg-success-lt text-success px-3 py-2"><i class="ti ti-check me-1"></i>Aman / Aktif</span>
                        @else
                            <span class="badge bg-warning-lt text-warning px-3 py-2"><i class="ti ti-alert-triangle me-1"></i>Perlu Perhatian</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>

        <div class="row row-cards">
            {{-- Daftar IP Terblokir & Blokir Manual --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-ban me-2 text-danger"></i>Daftar IP Terblokir</h3>
                    </div>
                    <div class="card-body border-bottom">
                        <form action="{{ route('admin.security.block-ip') }}" method="POST" class="row g-2">
                            @csrf
                            <div class="col-sm-5">
                                <input type="text" name="ip_address" class="form-control form-control-sm" placeholder="Contoh: 192.168.1.50" required />
                            </div>
                            <div class="col-sm-4">
                                <input type="text" name="reason" class="form-control form-control-sm" placeholder="Alasan blokir" />
                            </div>
                            <div class="col-sm-3">
                                <button type="submit" class="btn btn-sm btn-danger w-100">Blokir IP</button>
                            </div>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-sm">
                            <thead>
                                <tr>
                                    <th>IP Address</th>
                                    <th>Alasan</th>
                                    <th>Sumber</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($blockedIps as $b)
                                    <tr>
                                        <td class="font-monospace small fw-bold text-danger">{{ $b->ip_address }}</td>
                                        <td class="small text-secondary">{{ \Illuminate\Support\Str::limit($b->reason, 36) }}</td>
                                        <td><span class="badge bg-secondary-lt">{{ strtoupper($b->blocked_by) }}</span></td>
                                        <td>
                                            <form action="{{ route('admin.security.unblock-ip', $b) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-success">Buka</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">Belum ada IP yang diblokir.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Log Percobaan Penyerangan --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-activity me-2 text-warning"></i>Log Percobaan Penyerangan Terbaru</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-sm">
                            <thead>
                                <tr>
                                    <th>IP</th>
                                    <th>Jenis Ancaman</th>
                                    <th>Path</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($logs as $log)
                                    <tr>
                                        <td class="font-monospace small fw-bold">{{ $log->ip_address }}</td>
                                        <td><span class="badge bg-danger-lt text-danger">{{ $log->threat_type }}</span></td>
                                        <td class="small text-secondary font-monospace">{{ $log->path }}</td>
                                        <td class="small text-secondary">{{ $log->created_at->format('d M H:i:s') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-secondary py-4">Belum ada percobaan serangan yang tercatat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
