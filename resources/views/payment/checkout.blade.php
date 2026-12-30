@extends('layouts.app')

@section('title', 'Upgrade Akses & Pembayaran QRIS')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Pembayaran SumoPod QRIS</div>
                <h2 class="page-title">Pilih Paket Akses Latihan</h2>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row row-cards mb-4">
            @foreach ($plans as $code => $item)
                <div class="col-md-4">
                    <div class="card apple-card-hover h-100 {{ $planCode === $code ? 'border-primary' : '' }}">
                        @if ($planCode === $code)
                            <div class="card-status-top bg-primary"></div>
                        @endif
                        <div class="card-body d-flex flex-column">
                            <div class="text-secondary small text-uppercase fw-semibold">{{ $item['days'] }} Hari Akses</div>
                            <h3 class="h2 fw-bold mb-1">{{ $item['name'] }}</h3>
                            <div class="display-6 fw-bold text-primary mb-3 tabular-nums">
                                Rp{{ number_format($item['amount'], 0, ',', '.') }}
                            </div>
                            <form action="{{ route('payment.process') }}" method="POST" class="mt-auto">
                                @csrf
                                <input type="hidden" name="plan_code" value="{{ $code }}" />
                                <button type="submit" class="btn {{ $planCode === $code ? 'btn-primary' : 'btn-outline-primary' }} btn-pill w-100">
                                    <i class="ti ti-qrcode me-1"></i> Bayar dengan QRIS SumoPod
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Riwayat Pembayaran Anda</h3>
            </div>
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Referensi</th>
                            <th>Paket</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myTransactions as $trx)
                            <tr>
                                <td class="font-monospace small fw-bold">{{ $trx->reference }}</td>
                                <td>{{ $trx->plan_name }}</td>
                                <td class="tabular-nums">Rp{{ number_format($trx->amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge {{ $trx->status === 'paid' ? 'bg-success-lt text-success' : 'bg-warning-lt text-warning' }}">
                                        {{ strtoupper($trx->status) }}
                                    </span>
                                </td>
                                <td class="small text-secondary">{{ $trx->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
