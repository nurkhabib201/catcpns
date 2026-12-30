@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Panel Administrator</div>
                <h2 class="page-title">Dashboard Admin Simulasi CPNS</h2>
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
        <div class="row row-deck row-cards mb-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Peserta</div>
                        <div class="h1 mb-0 text-primary tabular-nums">{{ $stats['clients'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Paket Soal</div>
                        <div class="h1 mb-0 text-indigo tabular-nums">{{ $stats['packages'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Total Butir Soal</div>
                        <div class="h1 mb-0 text-teal tabular-nums">{{ $stats['questions'] }}</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card apple-card-hover">
                    <div class="card-body">
                        <div class="text-secondary small">Tryout Diselesaikan</div>
                        <div class="h1 mb-0 text-success tabular-nums">{{ $stats['completed_exams'] }}</div>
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
                                    <span class="fw-medium">{{ $c['packages'] }} Paket • {{ $c['questions'] }} Soal</span>
                                    <div class="small text-secondary">{{ $c['attempts'] }}x dikerjakan peserta</div>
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
