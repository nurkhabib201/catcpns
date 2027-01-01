@extends('layouts.app')

@section('title', 'Hasil & Pembahasan: ' . $package->title)

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Evaluasi CATCPNS</div>
                <h2 class="page-title">Hasil, Peringkat &amp; Pembahasan — {{ $package->title }}</h2>
            </div>
            <div class="col-auto ms-auto d-flex gap-2">
                <a href="{{ route('packages.index', ['category' => $package->category]) }}" class="btn btn-outline-primary">
                    <i class="ti ti-books me-1"></i> Paket {{ $package->category }} Lainnya
                </a>
                <form action="{{ route('exam.start', $package) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-primary">
                        <i class="ti ti-refresh me-1"></i> Ulangi Paket Ini
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        {{-- Kartu Ringkasan Skor CAT + Benar/Salah + Peringkat --}}
        <div class="row row-cards mb-4">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-status-top bg-{{ $session->is_passed ? 'success' : 'danger' }}"></div>
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <div class="text-secondary small mb-1">Skor CAT {{ $package->category }} Anda</div>
                        <div class="display-4 fw-bold tabular-nums text-{{ $session->is_passed ? 'success' : 'danger' }}">
                            {{ $session->total_score }} <span class="fs-3 text-secondary">/ {{ $package->maxScore() }}</span>
                        </div>
                        <div class="mt-2">
                            @if ($session->is_passed)
                                <span class="badge bg-success text-white px-3 py-2">
                                    <i class="ti ti-circle-check me-1"></i>
                                    {{ $package->isCombinedSkd() ? 'Memenuhi Passing Grade ' . $package->category . ' (3 Subtes)' : 'Memenuhi Ambang Batas (' . $package->passing_grade . ')' }}
                                </span>
                            @else
                                <span class="badge bg-danger text-white px-3 py-2">
                                    <i class="ti ti-alert-circle me-1"></i>
                                    {{ $package->isCombinedSkd() ? 'Belum Memenuhi Passing Grade ' . $package->category : 'Belum Mencapai Ambang Batas (' . $package->passing_grade . ')' }}
                                </span>
                            @endif
                        </div>

                        <div class="row g-2 mt-3 pt-3 border-top text-center">
                            @if ($package->category === 'TKP')
                                <div class="col-4">
                                    <div class="h3 mb-0 text-success tabular-nums">{{ $session->correct_count }}</div>
                                    <div class="small text-secondary">Poin 5</div>
                                </div>
                                <div class="col-4">
                                    <div class="h3 mb-0 text-primary tabular-nums">{{ 30 - $session->unanswered_count }}</div>
                                    <div class="small text-secondary">Terjawab</div>
                                </div>
                                <div class="col-4">
                                    <div class="h3 mb-0 text-secondary tabular-nums">{{ $session->unanswered_count }}</div>
                                    <div class="small text-secondary">Kosong</div>
                                </div>
                            @else
                                <div class="col-4">
                                    <div class="h3 mb-0 text-success tabular-nums">{{ $session->correct_count }}</div>
                                    <div class="small text-secondary">Benar (+5)</div>
                                </div>
                                <div class="col-4">
                                    <div class="h3 mb-0 text-danger tabular-nums">{{ $session->wrong_count }}</div>
                                    <div class="small text-secondary">Salah (0)</div>
                                </div>
                                <div class="col-4">
                                    <div class="h3 mb-0 text-secondary tabular-nums">{{ $session->unanswered_count }}</div>
                                    <div class="small text-secondary">Kosong (0)</div>
                                </div>
                            @endif
                        </div>

                        <div class="text-secondary small mt-3">
                            Durasi: <strong>{{ $session->durationFormatted() }}</strong>
                            @if ($myRank)
                                • Peringkat Anda: <strong class="text-primary">#{{ $myRank }}</strong> dari {{ $totalRankedUsers }} peserta
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian Per Sub-Topik --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title">Rincian Sub-Topik</h3>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-3">
                            @foreach ($topicStats as $topic => $stat)
                                @php
                                    $pct = $stat['max'] > 0 ? round(($stat['score'] / $stat['max']) * 100) : 0;
                                    $barColor = $pct < 50 ? 'danger' : ($pct < 75 ? 'warning' : 'success');
                                @endphp
                                <div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="fw-medium">{{ $topic }} ({{ $stat['count'] }})</span>
                                        <span class="fw-bold tabular-nums">{{ $stat['score'] }}/{{ $stat['max'] }} ({{ $pct }}%)</span>
                                    </div>
                                    <div class="progress progress-sm">
                                        <div class="progress-bar bg-{{ $barColor }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            {{-- Peringkat Paket Ini --}}
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h3 class="card-title"><i class="ti ti-trophy text-warning me-2"></i>Peringkat Paket Ini</h3>
                        <div class="card-actions">
                            <a href="{{ route('exam.ranking', ['category' => $package->category]) }}" class="btn btn-sm btn-outline-primary">Semua</a>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Peserta</th>
                                    <th class="text-end">Skor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($leaderboard as $idx => $row)
                                    @php $isMe = (int) $row->user_id === auth()->id(); @endphp
                                    <tr class="{{ $isMe ? 'bg-primary-lt fw-bold' : '' }}">
                                        <td class="tabular-nums">{{ $idx + 1 }}</td>
                                        <td>
                                            {{ $row->name }}
                                            @if ($isMe)
                                                <span class="badge bg-primary text-white ms-1">Anda</span>
                                            @endif
                                        </td>
                                        <td class="text-end tabular-nums fw-bold">{{ $row->best_score }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-secondary py-3">Belum ada peringkat.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.donation-nudge')
        @include('partials.adsense-slot', ['placement' => 'result'])

        {{-- Rincian Passing Grade 3 Subtes CAT BKN (Paket SKD Gabungan & Kedinasan) --}}
        @if ($package->isCombinedSkd())
            <div class="row row-cards mb-4">
                @foreach ([
                    ['code' => 'TWK', 'title' => 'Tes Wawasan Kebangsaan', 'score' => $session->twk_score ?? 0, 'max' => 150, 'pg' => 65, 'passed' => $session->twk_passed, 'color' => 'azure'],
                    ['code' => 'TIU', 'title' => 'Tes Intelegensia Umum', 'score' => $session->tiu_score ?? 0, 'max' => 175, 'pg' => 80, 'passed' => $session->tiu_passed, 'color' => 'indigo'],
                    ['code' => 'TKP', 'title' => 'Tes Karakteristik Pribadi', 'score' => $session->tkp_score ?? 0, 'max' => 225, 'pg' => 166, 'passed' => $session->tkp_passed, 'color' => 'teal'],
                ] as $sub)
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-status-top bg-{{ $sub['passed'] ? 'success' : 'danger' }}"></div>
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge bg-{{ $sub['color'] }} text-white">{{ $sub['code'] }}</span>
                                    @if ($sub['passed'])
                                        <span class="badge bg-success-lt text-success"><i class="ti ti-check me-1"></i>Memenuhi PG (&ge; {{ $sub['pg'] }})</span>
                                    @else
                                        <span class="badge bg-danger-lt text-danger"><i class="ti ti-x me-1"></i>Tidak Memenuhi (&lt; {{ $sub['pg'] }})</span>
                                    @endif
                                </div>
                                <div class="text-secondary small mb-1">{{ $sub['title'] }}</div>
                                <div class="h1 mb-2 tabular-nums">
                                    {{ $sub['score'] }} <span class="fs-4 text-secondary">/ {{ $sub['max'] }}</span>
                                </div>
                                <div class="progress progress-sm">
                                    @php $subPct = min(100, round(($sub['score'] / $sub['max']) * 100)); @endphp
                                    <div class="progress-bar bg-{{ $sub['passed'] ? 'success' : 'danger' }}" style="width: {{ $subPct }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        {{-- Pembahasan Lengkap --}}
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h3 class="card-title mb-0"><i class="ti ti-book-2 me-2 text-primary"></i>Pembahasan Lengkap ({{ $questions->count() }} Soal)</h3>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-primary filter-btn" onclick="filterReview('all', this)">Semua</button>
                    <button type="button" class="btn btn-outline-success filter-btn" onclick="filterReview('correct', this)">Benar / Poin 5</button>
                    <button type="button" class="btn btn-outline-danger filter-btn" onclick="filterReview('wrong', this)">Salah / Belum Maksimal</button>
                </div>
            </div>
            <div class="list-group list-group-flush">
                @foreach ($questions as $q)
                    @php
                        $ans = $answers->get($q->id);
                        $selected = $ans?->selected_option;
                        $score = $ans?->score ?? 0;
                        $qCat = $q->effectiveCategory();
                        $isTkp = $qCat === 'TKP';
                        $isCorrect = $isTkp ? ($score === 5) : ($selected === $q->correct_option);
                    @endphp
                    <div class="list-group-item p-4 review-item" data-status="{{ $isCorrect ? 'correct' : 'wrong' }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div>
                                <span class="badge bg-primary text-white me-1">No. {{ $q->number }}</span>
                                @if ($package->isCombinedSkd())
                                    <span class="badge bg-azure-lt text-azure me-1">{{ $qCat }}</span>
                                @endif
                                @if ($q->sub_topic)
                                    <span class="badge bg-secondary-lt">{{ $q->sub_topic }}</span>
                                @endif
                            </div>
                            <div>
                                @if ($isTkp)
                                    <span class="badge bg-{{ $score === 5 ? 'success' : ($score >= 3 ? 'warning' : 'danger') }}-lt">
                                        Poin Anda: {{ $score }} / 5
                                    </span>
                                @else
                                    @if (!$selected)
                                        <span class="badge bg-secondary-lt">Tidak Dijawab (0)</span>
                                    @elseif ($selected === $q->correct_option)
                                        <span class="badge bg-success-lt text-success"><i class="ti ti-check me-1"></i>Benar (+5)</span>
                                    @else
                                        <span class="badge bg-danger-lt text-danger"><i class="ti ti-x me-1"></i>Salah (0) — Kunci: {{ $q->correct_option }}</span>
                                    @endif
                                @endif
                            </div>
                        </div>

                        <div class="fw-medium fs-4 mb-3">@include('partials.question-content', ['text' => $q->question_text])</div>

                        <div class="row g-2 mb-3">
                            @foreach ($q->options() as $letter => $text)
                                @php
                                    $optScore = $q->scoreForOption($letter);
                                    $isUserChoice = $selected === $letter;
                                    $isBest = $isTkp ? ($optScore === 5) : ($q->correct_option === $letter);
                                    $boxClass = 'border bg-white';
                                    if ($isBest) {
                                        $boxClass = 'border-success bg-success-lt';
                                    } elseif ($isUserChoice && !$isBest) {
                                        $boxClass = 'border-danger bg-danger-lt';
                                    }
                                @endphp
                                <div class="col-12">
                                    <div class="p-2 px-3 rounded border {{ $boxClass }} d-flex justify-content-between align-items-center gap-2">
                                        <div>
                                            <strong>{{ $letter }}.</strong>
                                            <span class="d-inline-block align-middle">@include('partials.question-content', ['text' => $text])</span>
                                            @if ($isUserChoice)
                                                <span class="badge bg-dark text-white ms-2">Jawaban Anda</span>
                                            @endif
                                        </div>
                                        @if ($isTkp)
                                            <span class="badge bg-secondary-lt">Poin {{ $optScore }}</span>
                                        @elseif ($isBest)
                                            <span class="badge bg-success text-white">Kunci Benar</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($q->explanation)
                            <div class="alert alert-info mb-0 py-2 px-3 small">
                                <strong><i class="ti ti-bulb me-1"></i>Pembahasan:</strong> {{ $q->explanation }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterReview(status, btn) {
    document.querySelectorAll('.review-item').forEach(el => {
        if (status === 'all' || el.dataset.status === status) {
            el.classList.remove('d-none');
        } else {
            el.classList.add('d-none');
        }
    });
    document.querySelectorAll('.filter-btn').forEach(b => {
        b.classList.remove('btn-primary', 'btn-success', 'btn-danger');
        if (b === btn) {
            b.classList.add(status === 'correct' ? 'btn-success' : (status === 'wrong' ? 'btn-danger' : 'btn-primary'));
        }
    });
}
</script>
@endpush
