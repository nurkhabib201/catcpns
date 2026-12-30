@extends('layouts.app')

@section('title', 'Riwayat Transaksi Pembayaran')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Payment Gateway SumoPod</div>
                <h2 class="page-title">Daftar Transaksi Peserta</h2>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('admin.payment.settings') }}" class="btn btn-outline-primary">
                    <i class="ti ti-settings me-1"></i> Pengaturan SumoPod
                </a>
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
                            <th>Referensi</th>
                            <th>Peserta</th>
                            <th>Paket</th>
                            <th>Nominal</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $trx)
                            <tr>
                                <td class="font-monospace small fw-bold">{{ $trx->reference }}</td>
                                <td>{{ $trx->user?->name ?? '-' }}</td>
                                <td>{{ $trx->plan_name }}</td>
                                <td class="tabular-nums fw-semibold">Rp{{ number_format($trx->amount, 0, ',', '.') }}</td>
                                <td>
                                    @if ($trx->status === 'paid')
                                        <span class="badge bg-success-lt text-success">Lunas</span>
                                    @elseif ($trx->status === 'pending')
                                        <span class="badge bg-warning-lt text-warning">Pending</span>
                                    @else
                                        <span class="badge bg-danger-lt text-danger">{{ ucfirst($trx->status) }}</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">{{ $trx->created_at->format('d M Y H:i') }}</td>
                                <td class="text-end">
                                    @if ($trx->status === 'pending')
                                        <form action="{{ route('admin.transactions.mark-paid', $trx) }}" method="POST" onsubmit="return confirm('Tandai transaksi {{ $trx->reference }} sebagai Lunas?');">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">Aktifkan Manual</button>
                                        </form>
                                    @else
                                        <span class="text-secondary small">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-secondary py-5">Belum ada transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($transactions->hasPages())
                <div class="card-footer">{{ $transactions->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
