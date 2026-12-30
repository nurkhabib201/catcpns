@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Panel Administrator</div>
                <h2 class="page-title">Dashboard Admin CATCPNS</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('bank.index') }}" class="btn btn-primary btn-pill">
                    <i class="ti ti-database-edit me-1"></i> Kelola Bank Soal
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        @foreach ($serverHealth['alarms'] as $alarm)
            <div class="alert alert-{{ $alarm['level'] === 'danger' ? 'danger' : 'warning' }} alert-important mb-3" role="alert">
                <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-alert-triangle fs-2"></i>
                    <div>
                        <div class="fw-bold">{{ $alarm['title'] }}</div>
                        <div class="small">{{ $alarm['message'] }}</div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Peserta</div>
                        <div class="h1 mb-0 text-primary tabular-nums">{{ number_format($stats['clients'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Paket Soal</div>
                        <div class="h1 mb-0 text-indigo tabular-nums">{{ number_format($stats['packages'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Butir Soal</div>
                        <div class="h1 mb-0 text-teal tabular-nums">{{ number_format($stats['questions'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Tryout Diselesaikan</div>
                        <div class="h1 mb-0 text-success tabular-nums">{{ number_format($stats['completed_exams'], 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards mb-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Pengunjung</h3>
                    </div>
                    <div class="card-body">
                        <div class="row text-center g-3">
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Hari ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($visitorStats['today'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Bulan ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($visitorStats['month'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Tahun ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($visitorStats['year'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Total</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($visitorStats['total'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="small text-secondary mt-3">Unik per hari. Pengunjung hari ini ikut menambah bulan dan tahun ini.</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Peserta Daftar &amp; Akun</h3>
                    </div>
                    <div class="card-body">
                        <div class="row text-center g-3">
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Daftar hari ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($accountStats['today'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Daftar bulan ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($accountStats['month'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Daftar tahun ini</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($accountStats['year'], 0, ',', '.') }}</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="text-secondary small">Total akun</div>
                                <div class="h2 mb-0 tabular-nums">{{ number_format($accountStats['total'], 0, ',', '.') }}</div>
                            </div>
                        </div>
                        <div class="small text-secondary mt-3">
                            Akun peserta <strong class="tabular-nums">{{ number_format($accountStats['participants'], 0, ',', '.') }}</strong>
                            &middot; Admin <strong class="tabular-nums">{{ number_format($accountStats['admins'], 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kesehatan Server VPS (RAM, Swap & Storage + Alarm Upgrade) --}}
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0"><i class="ti ti-server me-2 text-primary"></i>Kesehatan Server VPS (RAM &amp; Storage)</h3>
                @if ($serverHealth['overall'] === 'danger')
                    <span class="badge bg-danger text-white">ALARM: Perlu Upgrade VPS</span>
                @elseif ($serverHealth['overall'] === 'warning')
                    <span class="badge bg-warning text-dark">Waspada: Mulai Padat</span>
                @else
                    <span class="badge bg-success-lt text-success">Aman &amp; Sehat</span>
                @endif
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        @if ($serverHealth['ram']['supported'])
                            @php
                                $ramPct = $serverHealth['ram']['used_pct'];
                                $ramBar = $serverHealth['ram']['avail_mb'] < 250 || $ramPct >= 88 ? 'bg-danger' : ($serverHealth['ram']['avail_mb'] < 450 || $ramPct >= 78 ? 'bg-warning' : 'bg-primary');
                            @endphp
                            <div class="d-flex justify-content-between align-items-baseline mb-1">
                                <span class="fw-semibold">Memori RAM</span>
                                <span class="small text-secondary tabular-nums">
                                    Terpakai <strong>{{ number_format($serverHealth['ram']['used_mb'], 0, ',', '.') }} MB</strong> / {{ number_format($serverHealth['ram']['total_mb'], 0, ',', '.') }} MB
                                    (Sisa: <strong class="{{ $serverHealth['ram']['avail_mb'] < 250 ? 'text-danger' : 'text-success' }}">{{ number_format($serverHealth['ram']['avail_mb'], 0, ',', '.') }} MB</strong>)
                                </span>
                            </div>
                            <div class="progress progress-sm mb-2">
                                <div class="progress-bar {{ $ramBar }}" style="width: {{ min(100, $ramPct) }}%"></div>
                            </div>
                            <div class="small text-secondary">
                                @if ($serverHealth['swap']['supported'])
                                    Swap terpakai: {{ number_format($serverHealth['swap']['used_mb'], 0, ',', '.') }} MB / {{ number_format($serverHealth['swap']['total_mb'], 0, ',', '.') }} MB ·
                                @endif
                                Alarm merah aktif jika RAM tersedia &lt; 250 MB.
                            </div>
                        @else
                            <div class="fw-semibold mb-1">Memori RAM</div>
                            <div class="small text-secondary">Statistik RAM otomatis tampil di server Linux VPS (<code>/proc/meminfo</code>).</div>
                        @endif
                    </div>

                    <div class="col-md-6">
                        @php
                            $diskPct = $serverHealth['disk']['used_pct'];
                            $diskBar = $diskPct >= 85 || $serverHealth['disk']['free_gb'] < 3 ? 'bg-danger' : ($diskPct >= 75 || $serverHealth['disk']['free_gb'] < 6 ? 'bg-warning' : 'bg-teal');
                        @endphp
                        <div class="d-flex justify-content-between align-items-baseline mb-1">
                            <span class="fw-semibold">Storage / Disk</span>
                            <span class="small text-secondary tabular-nums">
                                Terpakai <strong>{{ $serverHealth['disk']['used_gb'] }} GB</strong> / {{ $serverHealth['disk']['total_gb'] }} GB
                                (Sisa: <strong class="{{ $diskPct >= 85 ? 'text-danger' : 'text-success' }}">{{ $serverHealth['disk']['free_gb'] }} GB</strong>)
                            </span>
                        </div>
                        <div class="progress progress-sm mb-2">
                            <div class="progress-bar {{ $diskBar }}" style="width: {{ min(100, $diskPct) }}%"></div>
                        </div>
                        <div class="small text-secondary">
                            Terpakai {{ $diskPct }}% · Alarm merah aktif jika pemakaian &ge; 85% atau sisa &lt; 3 GB.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Ringkasan Bank Soal</h3>
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach (['TWK' => 'azure', 'TIU' => 'indigo', 'TKP' => 'teal'] as $cat => $color)
                            @php $c = $categoryStats[$cat]; @endphp
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="badge bg-{{ $color }} text-white me-2">{{ $cat }}</span>
                                    <span class="fw-medium">{{ number_format($c['packages'], 0, ',', '.') }} Paket • {{ number_format($c['questions'], 0, ',', '.') }} Soal</span>
                                    <div class="small text-secondary">{{ number_format($c['attempts'], 0, ',', '.') }}x dikerjakan peserta</div>
                                </div>
                                <a href="{{ route('bank.index', ['category' => $cat]) }}" class="btn btn-sm btn-outline-{{ $color }}">Kelola</a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Aktivitas Tryout Peserta Terbaru</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Peserta</th>
                                    <th>Paket</th>
                                    <th>Skor</th>
                                    <th>Status</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentExams as $exam)
                                    <tr>
                                        <td class="fw-medium">{{ $exam->user?->name ?? '-' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $exam->package->categoryColor() }}-lt text-{{ $exam->package->categoryColor() }} me-1">{{ $exam->package->category }}</span>
                                            {{ $exam->package->title }}
                                        </td>
                                        <td class="fw-bold tabular-nums">{{ $exam->total_score }} / 150</td>
                                        <td>
                                            @if ($exam->is_passed)
                                                <span class="badge bg-success-lt text-success">Lulus PG</span>
                                            @else
                                                <span class="badge bg-danger-lt text-danger">Belum PG</span>
                                            @endif
                                        </td>
                                        <td class="small text-secondary">{{ $exam->finished_at?->format('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">Belum ada peserta yang menyelesaikan ujian.</td>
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
