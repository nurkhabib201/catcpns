@extends('layouts.app')

@section('title', 'Ujian CAT: ' . $package->title)

@push('styles')
<style>
    .cat-topbar {
        background: linear-gradient(135deg, #0b1922 0%, #0f2932 55%, #172554 100%);
        color: #ffffff;
        border-radius: 16px;
    }
    .nav-grid-btn {
        width: 38px;
        height: 36px;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0;
        border-radius: 8px !important;
        font-variant-numeric: tabular-nums;
    }
    .nav-grid-btn.active-q {
        background-color: #f5b841 !important;
        border-color: #f5b841 !important;
        color: #1d1d1f !important;
        box-shadow: 0 0 0 3px rgba(245, 184, 65, 0.35);
    }
</style>
@endpush

@section('content')
@php
    $totalQ = $questions->count();
    $initialAnswered = $answers->whereNotNull('selected_option')->count();
    $initialPct = $totalQ > 0 ? round(($initialAnswered / $totalQ) * 100) : 0;
@endphp

<div class="page-body pt-3">
    <div class="container-fluid px-3 px-lg-4">
        {{-- Top Bar CAT: Judul + Progress Bar + Timer + Selesai --}}
        <div class="cat-topbar px-4 py-3 mb-4 shadow-sm">
            <div class="row align-items-center g-3">
                <div class="col-lg-4">
                    <div class="fw-bold fs-3">Simulasi CAT {{ $package->category }}</div>
                    <div class="small" style="color: rgba(255,255,255,0.75);">
                        Peserta: <strong class="text-white">{{ auth()->user()->name }}</strong> &middot; {{ $package->title }}
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="d-flex justify-content-between small mb-1" style="color: rgba(255,255,255,0.85);">
                        <span>Progres Pengerjaan</span>
                        <strong class="tabular-nums" id="progress-label">{{ $initialAnswered }} / {{ $totalQ }}</strong>
                    </div>
                    <div class="progress" style="height: 8px; background: rgba(255,255,255,0.18);">
                        <div class="progress-bar" id="exam-progress-bar" style="width: {{ $initialPct }}%; background-color: #2dd4bf;"></div>
                    </div>
                </div>

                <div class="col-lg-4 d-flex align-items-center justify-content-lg-end gap-2">
                    <div class="px-3 py-2 rounded-pill d-flex align-items-center gap-2 tabular-nums fw-bold fs-4"
                         id="exam-timer-box"
                         style="background: rgba(255,255,255,0.14); color: #ffffff;">
                        <i class="ti ti-clock" style="color: #2dd4bf;"></i>
                        <span id="exam-timer">00:00:00</span>
                    </div>

                    <form id="finish-form" action="{{ route('exam.finish', $session) }}" method="POST" onsubmit="return confirm('Yakin ingin mengakhiri simulasi dan melihat skor sekarang?');">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-pill px-3">
                            <i class="ti ti-check me-1"></i> Selesai
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Panel Kiri: Navigasi Soal (Bebas Klik Nomor Mana Saja) --}}
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 76px;">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0"><i class="ti ti-grid-dots me-2 text-primary"></i>Navigasi Soal</h3>
                        <span class="small text-secondary">Klik nomor bebas</span>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-wrap gap-2 mb-4" id="question-grid">
                            @foreach ($questions as $index => $q)
                                @php
                                    $ans = $answers->get($q->id);
                                    $btnClass = 'btn-danger'; // Belum dijawab = Merah
                                    if ($ans?->is_doubtful) {
                                        $btnClass = 'btn-warning';
                                    } elseif ($ans?->selected_option) {
                                        $btnClass = 'btn-success'; // Sudah dijawab = Hijau
                                    }
                                @endphp
                                <button type="button"
                                        class="btn {{ $btnClass }} nav-grid-btn {{ $index === 0 ? 'active-q' : '' }}"
                                        id="nav-btn-{{ $index }}"
                                        onclick="goToQuestion({{ $index }})">
                                    {{ $q->number }}
                                </button>
                            @endforeach
                        </div>

                        <div class="border-top pt-3 small d-flex flex-column gap-2">
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="badge bg-success rounded-circle p-2"> </span> Sudah Dijawab
                                </span>
                                <strong class="tabular-nums" id="count-answered">{{ $initialAnswered }}</strong>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="badge rounded-circle p-2" style="background-color: #f5b841;"> </span> Soal Aktif / Ragu
                                </span>
                                <strong class="tabular-nums" id="count-doubtful">{{ $answers->where('is_doubtful', true)->count() }}</strong>
                            </div>
                            <div class="d-flex align-items-center justify-content-between">
                                <span class="d-flex align-items-center gap-2">
                                    <span class="badge bg-danger rounded-circle p-2"> </span> Belum Dijawab
                                </span>
                                <strong class="tabular-nums" id="count-unanswered">{{ $totalQ - $initialAnswered }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Panel Kanan: Area Soal Utama --}}
            <div class="col-lg-8">
                @foreach ($questions as $index => $q)
                    @php
                        $ans = $answers->get($q->id);
                        $selected = $ans?->selected_option;
                        $isDoubtful = (bool) ($ans?->is_doubtful);
                        $qCat = $q->effectiveCategory();
                        $catTitle = match ($qCat) {
                            'TWK' => 'Tes Wawasan Kebangsaan (TWK)',
                            'TIU' => 'Tes Intelegensia Umum (TIU)',
                            'TKP' => 'Tes Karakteristik Pribadi (TKP)',
                            default => $qCat,
                        };
                    @endphp
                    <div class="card question-pane {{ $index === 0 ? '' : 'd-none' }}"
                         data-index="{{ $index }}"
                         data-question-id="{{ $q->id }}">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <h3 class="h2 fw-bold mb-1">Soal {{ $q->number }} dari {{ $totalQ }}</h3>
                                <div class="d-flex flex-wrap gap-2">
                                    <span class="badge bg-primary text-white">{{ $catTitle }}</span>
                                    @if ($q->sub_topic)
                                        <span class="badge bg-secondary-lt">{{ $q->sub_topic }}</span>
                                    @endif
                                </div>
                            </div>
                            <span class="small text-secondary save-status" id="status-{{ $q->id }}">Tersimpan</span>
                        </div>

                        <div class="card-body">
                            <div class="p-3 rounded mb-4" style="background: #f8fafc; border-left: 4px solid #007AFF;">
                                <p class="fs-3 lh-base mb-0" style="white-space: pre-line;">{{ $q->question_text }}</p>
                            </div>

                            <div class="d-flex flex-column gap-2">
                                @foreach ($q->options() as $letter => $text)
                                    <label class="card option-card p-3 mb-0 {{ $selected === $letter ? 'selected' : '' }}"
                                           data-option="{{ $letter }}"
                                           onclick="selectOption({{ $q->id }}, '{{ $letter }}', {{ $index }})">
                                        <div class="d-flex align-items-start gap-3">
                                            <span class="avatar avatar-sm rounded-circle {{ $selected === $letter ? 'bg-primary text-white' : 'bg-light text-dark' }} option-badge fw-bold">
                                                {{ $letter }}
                                            </span>
                                            <div class="flex-fill fs-4">{{ $text }}</div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex flex-wrap gap-2">
                                @if ($index < $totalQ - 1)
                                    <button type="button" class="btn btn-primary px-3" onclick="goToQuestion({{ $index + 1 }})">
                                        <i class="ti ti-device-floppy me-1"></i> Simpan dan Lanjutkan
                                    </button>
                                @else
                                    <button type="button" class="btn btn-success px-3" onclick="document.getElementById('finish-form').requestSubmit()">
                                        <i class="ti ti-check me-1"></i> Selesai &amp; Lihat Nilai
                                    </button>
                                @endif

                                <button type="button"
                                        class="btn {{ $isDoubtful ? 'btn-warning' : 'btn-outline-warning' }} doubtful-btn"
                                        onclick="toggleDoubtful({{ $q->id }}, {{ $index }})">
                                    <i class="ti ti-flag me-1"></i> Ragu-ragu
                                </button>

                                <button type="button" class="btn btn-outline-secondary" onclick="clearOption({{ $q->id }}, {{ $index }})">
                                    Hapus Pilihan
                                </button>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-secondary" onclick="goToQuestion({{ $index - 1 }})" {{ $index === 0 ? 'disabled' : '' }}>
                                    <i class="ti ti-arrow-left me-1"></i> Sebelumnya
                                </button>
                                @if ($index < $totalQ - 1)
                                    <button type="button" class="btn btn-outline-danger" onclick="skipQuestion({{ $index }})">
                                        <i class="ti ti-player-track-next me-1"></i> Lewatkan
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const totalQuestions = {{ $totalQ }};
const saveUrl = @json(route('exam.answer', $session));
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const state = {
    @foreach ($questions as $index => $q)
        @php $ans = $answers->get($q->id); @endphp
        {{ $q->id }}: {
            index: {{ $index }},
            selected: @json($ans?->selected_option),
            doubtful: {{ ($ans?->is_doubtful) ? 'true' : 'false' }},
        },
    @endforeach
};

let currentIndex = 0;

function goToQuestion(idx) {
    if (idx < 0 || idx >= totalQuestions) return;
    document.querySelectorAll('.question-pane').forEach(el => el.classList.add('d-none'));
    document.querySelector(`.question-pane[data-index="${idx}"]`).classList.remove('d-none');

    document.querySelectorAll('.nav-grid-btn').forEach(btn => btn.classList.remove('active-q'));
    document.getElementById(`nav-btn-${idx}`).classList.add('active-q');
    currentIndex = idx;
}

function skipQuestion(idx) {
    // Loncat ke soal berikutnya yang belum dijawab, atau ke soal selanjutnya
    const entries = Object.values(state);
    for (let i = idx + 1; i < entries.length; i++) {
        if (!entries[i].selected) {
            goToQuestion(i);
            return;
        }
    }
    if (idx + 1 < totalQuestions) {
        goToQuestion(idx + 1);
    }
}

function updateNavButton(questionId) {
    const item = state[questionId];
    const btn = document.getElementById(`nav-btn-${item.index}`);
    btn.classList.remove('btn-success', 'btn-warning', 'btn-danger');
    if (item.doubtful) {
        btn.classList.add('btn-warning');
    } else if (item.selected) {
        btn.classList.add('btn-success');
    } else {
        btn.classList.add('btn-danger');
    }
}

function renderOptionCards(questionId) {
    const pane = document.querySelector(`.question-pane[data-question-id="${questionId}"]`);
    const selected = state[questionId].selected;
    pane.querySelectorAll('.option-card').forEach(card => {
        const opt = card.getAttribute('data-option');
        const badge = card.querySelector('.option-badge');
        if (opt === selected) {
            card.classList.add('selected');
            badge.classList.remove('bg-light', 'text-dark');
            badge.classList.add('bg-primary', 'text-white');
        } else {
            card.classList.remove('selected');
            badge.classList.remove('bg-primary', 'text-white');
            badge.classList.add('bg-light', 'text-dark');
        }
    });

    const dBtn = pane.querySelector('.doubtful-btn');
    if (state[questionId].doubtful) {
        dBtn.classList.remove('btn-outline-warning');
        dBtn.classList.add('btn-warning');
    } else {
        dBtn.classList.remove('btn-warning');
        dBtn.classList.add('btn-outline-warning');
    }
}

function refreshCounts() {
    let answered = 0;
    let doubtful = 0;
    Object.values(state).forEach(item => {
        if (item.selected) answered++;
        if (item.doubtful) doubtful++;
    });
    document.getElementById('count-answered').textContent = answered;
    document.getElementById('count-doubtful').textContent = doubtful;
    document.getElementById('count-unanswered').textContent = totalQuestions - answered;

    const progressLabel = document.getElementById('progress-label');
    const progressBar = document.getElementById('exam-progress-bar');
    if (progressLabel) progressLabel.textContent = `${answered} / ${totalQuestions}`;
    if (progressBar) progressBar.style.width = `${Math.round((answered / totalQuestions) * 100)}%`;
}

async function persistAnswer(questionId) {
    const statusEl = document.getElementById(`status-${questionId}`);
    statusEl.textContent = 'Menyimpan...';

    try {
        const res = await fetch(saveUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                question_id: questionId,
                selected_option: state[questionId].selected,
                is_doubtful: state[questionId].doubtful,
            }),
        });
        const data = await res.json();
        if (data.expired && data.redirect) {
            window.location.href = data.redirect;
            return;
        }
        statusEl.textContent = data.ok ? 'Tersimpan' : 'Gagal simpan';
    } catch (e) {
        statusEl.textContent = 'Offline / gagal simpan';
    }
}

function selectOption(questionId, letter) {
    state[questionId].selected = letter;
    renderOptionCards(questionId);
    updateNavButton(questionId);
    refreshCounts();
    persistAnswer(questionId);
}

function clearOption(questionId) {
    state[questionId].selected = null;
    renderOptionCards(questionId);
    updateNavButton(questionId);
    refreshCounts();
    persistAnswer(questionId);
}

function toggleDoubtful(questionId) {
    state[questionId].doubtful = !state[questionId].doubtful;
    renderOptionCards(questionId);
    updateNavButton(questionId);
    refreshCounts();
    persistAnswer(questionId);
}

@if ($remainingSeconds !== null)
let remaining = {{ (int) $remainingSeconds }};
const timerEl = document.getElementById('exam-timer');
const timerBox = document.getElementById('exam-timer-box');

function updateTimer() {
    const hrs = Math.floor(remaining / 3600);
    const mins = Math.floor((remaining % 3600) / 60);
    const secs = remaining % 60;
    timerEl.textContent =
        String(hrs).padStart(2, '0') + ':' +
        String(mins).padStart(2, '0') + ':' +
        String(secs).padStart(2, '0');

    if (remaining <= 300 && timerBox) {
        timerBox.style.backgroundColor = '#ff3b30';
        timerBox.style.color = '#ffffff';
    }

    if (remaining <= 0) {
        clearInterval(timerInterval);
        document.getElementById('finish-form').submit();
        return;
    }
    remaining--;
}
updateTimer();
const timerInterval = setInterval(updateTimer, 1000);
@endif
</script>
@endpush
