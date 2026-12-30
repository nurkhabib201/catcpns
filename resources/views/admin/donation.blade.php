@extends('layouts.app')

@section('title', 'Pengaturan Donasi')

@section('content')
<div class="page-header d-print-none">
    <div class="container-fluid px-3 px-lg-4">
        <div class="page-pretitle">Donasi</div>
        <h2 class="page-title">Pengaturan Donasi</h2>
    </div>
</div>

<div class="page-body">
    <div class="container-fluid px-3 px-lg-4">
        <div class="row row-cards">
            <div class="col-lg-6">
                <form action="{{ route('admin.donation.update') }}" method="POST" class="card">
                    @csrf
                    @method('PUT')
                    <div class="card-header"><h3 class="card-title">Link Donasi Manual</h3></div>
                    <div class="card-body">
                        <label class="form-label">Link donasi (tulis sendiri)</label>
                        <input type="url" name="donation_link" class="form-control" maxlength="500"
                               value="{{ old('donation_link', $donationLink) }}"
                               placeholder="https://...">
                        <div class="form-hint mb-3">Kosongkan bila donasi link belum dibuka. Tombol di halaman /donasi membuka link ini.</div>

                        <label class="form-label">Pesan di halaman donasi</label>
                        <textarea name="donation_message" class="form-control" rows="3" maxlength="300"
                                  placeholder="CATCPNS gratis untuk semua. Donasi seikhlasnya...">{{ old('donation_message', $donationMessage) }}</textarea>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route('donation') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-pill">Lihat Halaman Donasi</a>
                        <button type="submit" class="btn btn-primary btn-pill px-4">Simpan</button>
                    </div>
                </form>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">QRIS Sumopod</h3></div>
                    <div class="card-body">
                        <p class="mb-2">Status:
                            @if ($qrisActive)
                                <span class="badge bg-green-lt text-green">Aktif ({{ $sumopodMode }})</span>
                            @else
                                <span class="badge bg-secondary-lt text-secondary">Belum aktif</span>
                            @endif
                        </p>
                        <p class="text-secondary small">API key dipasang di <a href="{{ route('admin.integrations') }}">Pengaturan Integrasi</a>, tersimpan terenkripsi, tidak pernah tampil di sini.</p>
                        <label class="form-label">Webhook URL (daftarkan di Sumopod)</label>
                        <input type="text" class="form-control font-monospace small" value="{{ $webhookUrl }}" readonly onclick="this.select()">
                        <div class="form-hint">Webhook Sumopod yang sudah ada di mikaylatech.web.id/webhook jangan ditimpa. Pakai router pusat di <code>docs/examples/</code>: order berawalan <code>CATCPNS-DONASI-</code> diteruskan ke URL ini, sisanya ke handler lama.</div>
                        <hr>
                        <div class="h2 mb-0">Rp{{ number_format($totalPaid, 0, ',', '.') }}</div>
                        <div class="text-secondary small">Total donasi QRIS lunas</div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Donasi QRIS Terakhir</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Order</th><th>Nama</th><th>Nominal</th><th>Status</th><th>Waktu</th><th></th></tr></thead>
                            <tbody>
                            @forelse ($donations as $donation)
                                <tr>
                                    <td class="font-monospace small">{{ $donation->order_id }}</td>
                                    <td>{{ $donation->name ?: 'Anonim' }}</td>
                                    <td>Rp{{ number_format($donation->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if ($donation->status === 'paid')<span class="badge bg-green-lt text-green">Lunas</span>
                                        @elseif ($donation->status === 'pending')<span class="badge bg-yellow-lt text-yellow">Menunggu</span>
                                        @elseif ($donation->status === 'cancelled')<span class="badge bg-secondary-lt text-secondary">Dibatalkan</span>
                                        @elseif ($donation->status === 'expired')<span class="badge bg-secondary-lt text-secondary">Kedaluwarsa</span>
                                        @elseif ($donation->status === 'failed')<span class="badge bg-red-lt text-red">Gagal</span>
                                        @else<span class="badge bg-secondary-lt text-secondary">{{ ucfirst($donation->status) }}</span>@endif
                                    </td>
                                    <td class="text-secondary small">{{ $donation->created_at?->format('d M Y H:i') }}</td>
                                    <td class="text-end">
                                        @if ($donation->status === 'pending')
                                            <form method="POST" action="{{ route('admin.donation.mark-paid', $donation) }}"
                                                  onsubmit="return confirm('Sudah cek pembayaran ini masuk di dashboard Sumopod?')">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-success btn-pill">Tandai Lunas</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada donasi QRIS.</td></tr>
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
