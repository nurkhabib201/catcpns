@extends('layouts.guest')

@section('title', 'Donasi CATCPNS')

@section('content')
<header class="navbar navbar-expand-md apple-navbar sticky-top">
    <div class="container-xl">
        <a href="{{ route('landing') }}" class="navbar-brand text-decoration-none d-flex align-items-center gap-2">
            <span class="avatar avatar-sm bg-primary text-white rounded">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
            </span>
            <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
        </a>
        <div class="ms-auto d-flex gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-pill px-3">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill px-3">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-pill px-3">Daftar Gratis</a>
            @endauth
        </div>
    </div>
</header>

<section class="py-5 gz-hero">
    <div class="container-xl py-3 text-center">
        <span class="gz-chip mb-3">Donasi sukarela</span>
        <h1 class="display-6 fw-bold text-white mb-2">Semua gratis. <span class="gz-grad-text">Donasi seikhlasnya.</span></h1>
        <p class="mb-0 mx-auto" style="max-width:560px;color:rgba(255,255,255,.78)">{{ $donationMessage }}</p>
    </div>
</section>

<div class="container-xl py-4" style="max-width:880px">
    @if (request('status') === 'terima-kasih')
        <div class="alert alert-success text-center">
            <span id="donation-thanks">Terima kasih sudah donasi. Status pembayaran sedang dicek otomatis.</span>
            <button type="button" class="btn btn-sm btn-outline-success btn-pill ms-2" id="donation-check">Cek Status</button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h2 class="h3 fw-bold mb-1">QRIS</h2>
                    <p class="text-secondary mb-3">Nominal bebas, mulai Rp1.000.</p>
                    @if ($qrisActive)
                        <form method="POST" action="{{ route('donation.checkout') }}">
                            @csrf
                            <div class="d-flex flex-wrap gap-2 mb-3" id="amount-presets">
                                @foreach ([5000, 10000, 25000, 50000] as $preset)
                                    <button type="button" class="btn btn-outline-primary btn-pill" data-amount="{{ $preset }}">Rp{{ number_format($preset, 0, ',', '.') }}</button>
                                @endforeach
                            </div>
                            <label class="form-label">Nominal (Rp)</label>
                            <input type="number" name="amount" id="donation-amount" class="form-control mb-3" min="1000" max="10000000" step="500" value="{{ old('amount', 10000) }}" required>
                            <label class="form-label">Nama (boleh kosong)</label>
                            <input type="text" name="name" class="form-control mb-3" maxlength="80" value="{{ old('name', auth()->user()?->name) }}">
                            <label class="form-label">Email (boleh kosong)</label>
                            <input type="email" name="email" class="form-control mb-3" maxlength="120" value="{{ old('email', auth()->user()?->email) }}">
                            @include('partials.turnstile')
                            <button type="submit" class="btn btn-primary btn-pill w-100 py-2 fw-semibold">Donasi via QRIS</button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">Donasi QRIS belum aktif.</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <h2 class="h3 fw-bold mb-1">Link Donasi</h2>
                    <p class="text-secondary mb-3">Donasi lewat link resmi yang disiapkan admin.</p>
                    @if ($donationLink)
                        <a href="{{ $donationLink }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-pill w-100 py-2 fw-semibold mt-auto">Buka Link Donasi</a>
                    @else
                        <div class="alert alert-secondary mb-0 mt-auto">Donasi belum dibuka.</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <p class="text-center text-secondary small mt-4 mb-0">Donasi tidak membuka fitur khusus. Semua paket tetap gratis untuk semua peserta.</p>
</div>

<footer class="pb-4">
    @include('partials.visitor-footer')
</footer>

<script>
document.querySelectorAll('#amount-presets [data-amount]').forEach(function (btn) {
    btn.addEventListener('click', function () {
        document.getElementById('donation-amount').value = btn.dataset.amount;
    });
});
(function () {
    var order = new URLSearchParams(location.search).get('order');
    var box = document.getElementById('donation-thanks');
    var btn = document.getElementById('donation-check');
    if (!order || !box) { if (btn) btn.style.display = 'none'; return; }
    var tries = 0;
    var timer = null;
    function check(manual) {
        return fetch('{{ url('/donasi/status') }}/' + encodeURIComponent(order))
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.status === 'paid') {
                    box.textContent = 'Donasi diterima. Terima kasih banyak!';
                    if (timer) clearInterval(timer);
                    if (btn) btn.style.display = 'none';
                } else if (manual) {
                    box.textContent = 'Pembayaran belum tercatat. Tunggu sebentar, lalu cek lagi.';
                }
            })
            .catch(function () {
                if (manual) box.textContent = 'Gagal cek status. Coba lagi sebentar.';
            });
    }
    if (btn) btn.addEventListener('click', function () { check(true); });
    check(false);
    timer = setInterval(function () {
        tries++;
        check(false);
        if (tries >= 24) clearInterval(timer);
    }, 5000);
})();
</script>
@endsection
