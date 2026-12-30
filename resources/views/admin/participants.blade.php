@extends('layouts.app')

@section('title', 'Daftar Peserta')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Monitoring Admin</div>
                <h2 class="page-title">Daftar Peserta</h2>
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
                            <th>Nama Peserta</th>
                            <th>Email</th>
                            <th>Tryout Selesai</th>
                            <th>Rata-rata Skor</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($clients as $client)
                            <tr>
                                <td class="fw-medium">{{ $client->name }}</td>
                                <td class="text-secondary">{{ $client->email }}</td>
                                <td class="tabular-nums">{{ $client->completed_exams_count }}x</td>
                                <td class="fw-bold tabular-nums">{{ $client->avg_score ? round($client->avg_score, 1) : '-' }}</td>
                                <td class="small text-secondary">{{ $client->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada peserta terdaftar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($clients->hasPages())
                <div class="card-footer">{{ $clients->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
