@extends('layouts.app')

@section('title', $activeCategory === 'KEDINASAN' ? 'Tryout Kedinasan' : 'Daftar Paket Soal ' . $activeCategory)

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">CATCPNS — {{ $activeCategory === 'KEDINASAN' ? 'Tryout Kedinasan' : 'Latihan SKD' }}</div>
                <h2 class="page-title">Pilih Paket Latihan ({{ $counts[$activeCategory] ?? 0 }} Paket)</h2>
            </div>
        </div>

        <ul class="nav apple-segmented mt-3">
            @foreach ([
                'SKD' => 'SKD Gabungan (TWK+TIU+TKP)',
                'KEDINASAN' => 'Tryout Kedinasan',
                'TWK' => 'TWK (Wawasan Kebangsaan)',
                'TIU' => 'TIU (Intelegensia Umum)',
                'TKP' => 'TKP (Karakteristik Pribadi)',
            ] as $cat => $label)
                <li class="nav-item">
                    <a href="{{ route('packages.index', ['category' => $cat]) }}"
                       class="nav-link {{ $activeCategory === $cat ? 'active fw-bold' : '' }}">
                        {{ $label }}
                        <span class="badge bg-secondary-lt ms-2">{{ $counts[$cat] ?? 0 }} Paket</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row row-cards">
            @foreach ($packages as $package)
                @php
                    $sessions = $userSessions->get($package->id, collect());
                    $inProgress = $sessions->firstWhere('status', 'in_progress');
                    $completed = $sessions->where('status', 'completed');
                    $bestScore = $completed->max('total_score');
                    $lastCompleted = $completed->sortByDesc('finished_at')->first();
                    $color = $package->categoryColor();
                @endphp
                <div class="col-md-6 col-lg-4">
                    <div class="card apple-card-hover h-100">
                        <div class="card-status-top bg-{{ $color }}"></div>
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-{{ $color }} text-white">{{ $package->category === 'KEDINASAN' ? 'Kedinasan' : $package->category }} • Paket {{ $package->number }}</span>
                                @if ($lastCompleted)
                                    <span class="badge {{ $lastCompleted->is_passed ? 'bg-success-lt text-success' : 'bg-warning-lt text-warning' }}">
                                        Terakhir: {{ $lastCompleted->total_score }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-lt">Belum dikerjakan</span>
                                @endif
                            </div>

                            <h3 class="card-title mb-1">{{ $package->title }}</h3>
                            <p class="text-secondary small mb-3">{{ $package->description }}</p>

                            <div class="row g-2 text-dark fw-semibold small mb-3 mt-auto">
                                <div class="col-4">
                                    <i class="ti ti-list-numbers me-1 text-primary"></i>{{ $package->expectedQuestionCount() }} Soal
                                </div>
                                <div class="col-4">
                                    <i class="ti ti-clock me-1 text-primary"></i>{{ $package->duration_minutes }} Menit
                                </div>
                                <div class="col-4">
                                    <i class="ti ti-target-arrow me-1 text-primary"></i>PG: {{ $package->passing_grade }}
                                </div>
                            </div>

                            @if ($bestScore !== null)
                                <div class="small text-dark fw-semibold mb-3">
                                    Skor terbaik: <strong class="fw-bold">{{ $bestScore }} / {{ $package->maxScore() }}</strong> ({{ $completed->count() }}x percobaan)
                                </div>
                            @endif

                            @if ($inProgress)
                                <a href="{{ route('exam.show', $inProgress) }}" class="btn btn-warning w-100">
                                    <i class="ti ti-player-play me-1"></i> Lanjutkan Simulasi
                                </a>
                            @elseif ($completed->isNotEmpty())
                                <form action="{{ route('exam.start', $package) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn text-white fw-semibold w-100 border-0"
                                            style="background: linear-gradient(135deg, #f97316, #dc2626);">
                                        <i class="ti ti-refresh me-1"></i> Kerjakan Lagi ({{ $package->duration_minutes }} Menit)
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('exam.start', $package) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-{{ $color }} w-100">
                                        <i class="ti ti-clock-play me-1"></i> Kerjakan Sekarang ({{ $package->duration_minutes }} Menit)
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($packages->hasPages())
            <div class="mt-4 d-flex justify-content-center">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
