@extends('layouts.app')

@section('title', 'Riwayat Latihan')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Evaluasi</div>
                <h2 class="page-title">Riwayat Simulasi CPNS</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Paket</th>
                            <th>Mode</th>
                            <th>Skor</th>
                            <th>Benar / Salah / Kosong</th>
                            <th>Status</th>
                            <th>Waktu</th>
                            <th class="w-1"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($sessions as $session)
                            <tr>
                                <td>
                                    <span class="badge bg-{{ $session->package->categoryColor() }}-lt text-{{ $session->package->categoryColor() }} me-1">
                                        {{ $session->package->category }}
                                    </span>
                                    <span class="fw-medium">{{ $session->package->title }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary-lt">{{ $session->mode === 'timed' ? 'CAT Timer' : 'Santai' }}</span>
                                </td>
                                <td class="fw-bold">{{ $session->total_score }} / {{ $session->package->maxScore() }}</td>
                                <td class="small text-secondary">
                                    @if ($session->package->category === 'TKP')
                                        Poin 5: {{ $session->correct_count }} • Kosong: {{ $session->unanswered_count }}
                                    @else
                                        B: {{ $session->correct_count }} • S: {{ $session->wrong_count }} • K: {{ $session->unanswered_count }}
                                    @endif
                                </td>
                                <td>
                                    @if ($session->status === 'in_progress')
                                        <span class="badge bg-warning-lt text-warning">Berlangsung</span>
                                    @elseif ($session->is_passed)
                                        <span class="badge bg-success-lt text-success">Lulus PG</span>
                                    @else
                                        <span class="badge bg-danger-lt text-danger">Belum PG</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">{{ $session->created_at->format('d M Y H:i') }}</td>
                                <td>
                                    @if ($session->status === 'in_progress')
                                        <a href="{{ route('exam.show', $session) }}" class="btn btn-sm btn-warning">Lanjutkan</a>
                                    @else
                                        <a href="{{ route('exam.result', $session) }}" class="btn btn-sm btn-outline-primary">Pembahasan</a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">
                                    Belum ada riwayat simulasi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($sessions->hasPages())
                <div class="card-footer">
                    {{ $sessions->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
