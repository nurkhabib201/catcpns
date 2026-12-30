@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Selamat Datang, {{ $user->name }}</div>
                <h2 class="page-title">Dashboard Latihan SKD CPNS</h2>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <a href="{{ route('packages.index') }}" class="btn btn-primary">
                    <i class="ti ti-player-play me-1"></i> Pilih Paket Latihan
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        @php
            $cpnsDeadline = \Carbon\Carbon::create(2026, 12, 27, 23, 59, 59);
            $daysLeft = (int) now()->startOfDay()->diffInDays($cpnsDeadline->copy()->startOfDay(), false);
        @endphp
        @if ($daysLeft >= 0)
            <div class="alert alert-info mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <span class="badge bg-primary text-white me-2">CPNS 2026 DIBUKA</span>
                        Pendaftaran CPNS berlangsung sampai <strong>27 Desember 2026</strong> ({{ $daysLeft === 0 ? 'Hari Terakhir' : $daysLeft . ' hari lagi' }}). Fokuskan latihan pada paket yang skornya masih di bawah ambang batas!
                    </div>
                    <a href="{{ route('packages.index') }}" class="btn btn-sm btn-primary btn-pill">Mulai Tryout</a>
                </div>
            </div>
        @endif

        @if ($inProgressSessions->isNotEmpty())
            <div class="alert alert-warning mb-4">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div>
                        <strong><i class="ti ti-clock-play me-1"></i> Ada simulasi yang belum selesai!</strong>
                        @foreach ($inProgressSessions as $active)
                            <span class="ms-2 badge bg-warning-lt text-warning">{{ $active->package->title }}</span>
                        @endforeach
                    </div>
                    <a href="{{ route('exam.show', $inProgressSessions->first()) }}" class="btn btn-sm btn-warning">
                        Lanjutkan Simulasi
                    </a>
                </div>
            </div>
        @endif

        {{-- Ringkasan Kategori TWK, TIU, TKP --}}
        <div class="row row-deck row-cards mb-4">
            @foreach (['TWK' => 'azure', 'TIU' => 'indigo', 'TKP' => 'teal'] as $cat => $color)
                @php $sum = $categorySummary[$cat]; @endphp
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-status-top bg-{{ $color }}"></div>
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-{{ $color }} text-white">{{ $cat }}</span>
                                <span class="text-secondary small">{{ $sum['completed_packages'] }} / {{ $sum['total_packages'] }} Paket Selesai</span>
                            </div>
                            <div class="row align-items-baseline mb-2">
                                <div class="col">
                                    <div class="h1 mb-0">{{ $sum['avg_score'] }}</div>
                                    <div class="text-secondary small">Rata-rata Skor</div>
                                </div>
                                <div class="col-auto text-end">
                                    <div class="h3 mb-0 text-{{ $color }}">{{ $sum['best_score'] }}</div>
                                    <div class="text-secondary small">Skor Terbaik</div>
                                </div>
                            </div>
                            <div class="progress progress-sm mb-3">
                                @php $pct = $sum['total_packages'] > 0 ? round(($sum['completed_packages'] / $sum['total_packages']) * 100) : 0; @endphp
                                <div class="progress-bar bg-{{ $color }}" style="width: {{ $pct }}%"></div>
                            </div>
                            <a href="{{ route('packages.index', ['category' => $cat]) }}" class="btn btn-outline-{{ $color }} w-100 btn-sm">
                                Kerjakan Paket {{ $cat }} <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row row-cards">
            {{-- Latih Bagian yang Lemah --}}
            <div class="col-lg-5">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-target-arrow me-2 text-danger"></i>Latih Bagian yang Lemah</h3>
                    </div>
                    <div class="card-body">
                        @if ($weakTopics->isEmpty())
                            <div class="text-center text-secondary py-4">
                                <i class="ti ti-chart-dots fs-1 mb-2 d-block opacity-50"></i>
                                Belum ada data analisis. Selesaikan minimal 1 paket latihan untuk melihat topik terlemah Anda.
                            </div>
                        @else
                            <p class="text-secondary small mb-3">
                                Daftar sub-topik dengan rata-rata poin terendah dari tryout yang sudah Anda selesaikan (maksimal 5 poin/soal):
                            </p>
                            <div class="list-group list-group-flush">
                                @foreach ($weakTopics as $topic)
                                    @php
                                        $avg = round($topic->avg_score, 2);
                                        $pct = round(($avg / 5) * 100);
                                        $badgeColor = $pct < 50 ? 'danger' : ($pct < 75 ? 'warning' : 'success');
                                    @endphp
                                    <div class="list-group-item px-0">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <div>
                                                <span class="badge bg-secondary-lt me-1">{{ $topic->category }}</span>
                                                <span class="fw-medium">{{ $topic->sub_topic }}</span>
                                            </div>
                                            <span class="badge bg-{{ $badgeColor }}-lt text-{{ $badgeColor }}">{{ $avg }} / 5.0</span>
                                        </div>
                                        <div class="progress progress-sm">
                                            <div class="progress-bar bg-{{ $badgeColor }}" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <div class="d-flex justify-content-between mt-1 small text-secondary">
                                            <span>{{ $topic->total_answered }} soal dikerjakan</span>
                                            <a href="{{ route('packages.index', ['category' => $topic->category]) }}">Latih {{ $topic->category }} &rarr;</a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Riwayat Latihan Terakhir --}}
            <div class="col-lg-7">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-history me-2 text-primary"></i>Riwayat Tryout Terbaru</h3>
                        <div class="card-actions">
                            <a href="{{ route('exam.history') }}" class="btn btn-sm btn-outline-primary">Semua Riwayat</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Paket</th>
                                    <th>Skor</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th class="w-1"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($completedSessions as $session)
                                    <tr>
                                        <td>
                                            <span class="badge bg-{{ $session->package->categoryColor() }}-lt text-{{ $session->package->categoryColor() }} me-1">
                                                {{ $session->package->category }}
                                            </span>
                                            <span class="fw-medium">{{ $session->package->title }}</span>
                                        </td>
                                        <td class="fw-bold">{{ $session->total_score }} <span class="text-secondary fw-normal">/ 150</span></td>
                                        <td>
                                            @if ($session->is_passed)
                                                <span class="badge bg-success-lt text-success">Lulus PG</span>
                                            @else
                                                <span class="badge bg-danger-lt text-danger">Belum PG</span>
                                            @endif
                                        </td>
                                        <td class="text-secondary small">{{ $session->finished_at?->format('d M Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('exam.result', $session) }}" class="btn btn-sm btn-outline-primary">Pembahasan</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-secondary py-4">
                                            Belum ada riwayat tryout. Yuk mulai dari Paket 1!
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        @include('partials.adsense-slot', ['placement' => 'dashboard'])
    </div>
</div>
@endsection
