@extends('layouts.app')

@section('title', 'Peringkat Peserta')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Leaderboard Nasional Latihan</div>
                <h2 class="page-title"><i class="ti ti-trophy text-warning me-2"></i>Peringkat Peserta</h2>
            </div>
        </div>

        <ul class="nav apple-segmented mt-3">
            @foreach (['ALL' => 'Semua Kategori', 'SKD' => 'SKD Gabungan', 'KEDINASAN' => 'Tryout Kedinasan', 'TWK' => 'TWK', 'TIU' => 'TIU', 'TKP' => 'TKP'] as $cat => $label)
                <li class="nav-item">
                    <a href="{{ route('exam.ranking', ['category' => $cat]) }}" class="nav-link {{ $category === $cat ? 'active' : '' }}">
                        {{ $label }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th class="w-1">Peringkat</th>
                            <th>Nama Peserta</th>
                            <th>Tryout Selesai</th>
                            <th>Rata-rata Skor</th>
                            <th>Skor Tertinggi</th>
                            <th>Total Poin</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rankings as $idx => $row)
                            @php
                                $rank = ($rankings->currentPage() - 1) * $rankings->perPage() + $idx + 1;
                                $isMe = (int) $row->user_id === auth()->id();
                            @endphp
                            <tr class="{{ $isMe ? 'bg-primary-lt' : '' }}">
                                <td class="fw-bold tabular-nums">
                                    @if ($rank === 1)
                                        <span class="badge bg-warning text-white">#1</span>
                                    @elseif ($rank === 2)
                                        <span class="badge bg-secondary text-white">#2</span>
                                    @elseif ($rank === 3)
                                        <span class="badge bg-orange text-white">#3</span>
                                    @else
                                        #{{ $rank }}
                                    @endif
                                </td>
                                <td class="fw-medium">
                                    {{ $row->name }}
                                    @if ($isMe)
                                        <span class="badge bg-primary text-white ms-1">Anda</span>
                                    @endif
                                </td>
                                <td class="tabular-nums">{{ $row->total_attempts }}x</td>
                                <td class="fw-bold text-primary tabular-nums">{{ $row->avg_score }}</td>
                                <td class="tabular-nums">{{ $row->best_score }} / 150</td>
                                <td class="tabular-nums text-secondary">{{ $row->total_points }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-secondary py-5">
                                    Belum ada data peringkat untuk kategori ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($rankings->hasPages())
                <div class="card-footer">{{ $rankings->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
