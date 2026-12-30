@extends('layouts.app')

@section('title', 'Kelola Soal: ' . $package->title)

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">
                    <a href="{{ route('bank.index', ['category' => $package->category]) }}">&larr; Kembali ke Bank Soal {{ $package->category }}</a>
                </div>
                <h2 class="page-title">{{ $package->title }} ({{ $questions->count() }} Soal)</h2>
            </div>
            <div class="col-auto ms-auto">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-add-question">
                    <i class="ti ti-plus me-1"></i> Tambah Soal
                </button>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="list-group list-group-flush">
                @foreach ($questions as $q)
                    <div class="list-group-item p-3">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                            <div>
                                <span class="badge bg-primary text-white me-1">No. {{ $q->number }}</span>
                                @if ($q->sub_topic)
                                    <span class="badge bg-secondary-lt">{{ $q->sub_topic }}</span>
                                @endif
                            </div>
                            <div class="d-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modal-edit-{{ $q->id }}">
                                    <i class="ti ti-edit"></i> Edit
                                </button>
                                <form action="{{ route('bank.questions.destroy', $q) }}" method="POST" onsubmit="return confirm('Hapus soal nomor {{ $q->number }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="ti ti-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        <div class="fw-medium mb-2">{{ $q->question_text }}</div>
                        <div class="row g-1 small text-secondary">
                            @foreach ($q->options() as $letter => $text)
                                <div class="col-md-6">
                                    <strong>{{ $letter }}.</strong> {{ $text }}
                                    @if ($package->category === 'TKP')
                                        <span class="badge bg-teal-lt">Poin {{ $q->scoreForOption($letter) }}</span>
                                    @elseif ($q->correct_option === $letter)
                                        <span class="badge bg-success text-white">Kunci</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Modal Edit --}}
                    <div class="modal modal-blur fade" id="modal-edit-{{ $q->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('bank.questions.update', $q) }}" method="POST" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Soal No. {{ $q->number }}</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Sub-Topik</label>
                                        <input type="text" name="sub_topic" class="form-control" value="{{ $q->sub_topic }}" />
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Teks Soal</label>
                                        <textarea name="question_text" rows="3" class="form-control" required>{{ $q->question_text }}</textarea>
                                    </div>
                                    @foreach (['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e'] as $L => $l)
                                        <div class="row g-2 mb-2">
                                            <div class="col">
                                                <label class="form-label">Opsi {{ $L }}</label>
                                                <input type="text" name="option_{{ $l }}" class="form-control" value="{{ $q->{'option_'.$l} }}" required />
                                            </div>
                                            @if ($package->category === 'TKP')
                                                <div class="col-3">
                                                    <label class="form-label">Poin (1-5)</label>
                                                    <input type="number" min="1" max="5" name="score_{{ $l }}" class="form-control" value="{{ $q->{'score_'.$l} }}" required />
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                    @if ($package->category !== 'TKP')
                                        <div class="mb-3">
                                            <label class="form-label">Kunci Jawaban</label>
                                            <select name="correct_option" class="form-select" required>
                                                @foreach (['A', 'B', 'C', 'D', 'E'] as $L)
                                                    <option value="{{ $L }}" {{ $q->correct_option === $L ? 'selected' : '' }}>{{ $L }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <div class="mb-0">
                                        <label class="form-label">Pembahasan</label>
                                        <textarea name="explanation" rows="2" class="form-control">{{ $q->explanation }}</textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- Modal Tambah Soal --}}
<div class="modal modal-blur fade" id="modal-add-question" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('bank.questions.store', $package) }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Soal ke {{ $package->title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Sub-Topik</label>
                    <input type="text" name="sub_topic" class="form-control" placeholder="Contoh: Pancasila / Deret Angka / Pelayanan Publik" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Teks Soal</label>
                    <textarea name="question_text" rows="3" class="form-control" required></textarea>
                </div>
                @foreach (['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd', 'E' => 'e'] as $L => $l)
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label">Opsi {{ $L }}</label>
                            <input type="text" name="option_{{ $l }}" class="form-control" required />
                        </div>
                        @if ($package->category === 'TKP')
                            <div class="col-3">
                                <label class="form-label">Poin (1-5)</label>
                                <input type="number" min="1" max="5" name="score_{{ $l }}" class="form-control" value="{{ 6 - $loop->iteration }}" required />
                            </div>
                        @endif
                    </div>
                @endforeach
                @if ($package->category !== 'TKP')
                    <div class="mb-3">
                        <label class="form-label">Kunci Jawaban</label>
                        <select name="correct_option" class="form-select" required>
                            @foreach (['A', 'B', 'C', 'D', 'E'] as $L)
                                <option value="{{ $L }}">{{ $L }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="mb-0">
                    <label class="form-label">Pembahasan</label>
                    <textarea name="explanation" rows="2" class="form-control"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-link link-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Tambah Soal</button>
            </div>
        </form>
    </div>
</div>
@endsection
