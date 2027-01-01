@extends('layouts.guest')

@section('title', 'CATCPNS — Latihan SKD')

@section('content')
@push('styles')
<style>
    html { scroll-padding-top: 84px; }
</style>
@endpush
<div id="top-fixed-nav" class="fixed-top" style="z-index: 1030;">
    <header class="navbar navbar-expand-lg apple-navbar gz-public-nav">
        <div class="container-xl">
            <a href="{{ route('landing') }}" class="navbar-brand text-decoration-none d-flex align-items-center gap-2">
                @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-sm'])
                <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
            </a>

            <button class="navbar-toggler gz-burger" type="button" data-bs-toggle="collapse" data-bs-target="#landing-nav" aria-controls="landing-nav" aria-expanded="false" aria-label="Buka menu utama">
                <i class="ti ti-menu-2"></i>
            </button>

            <div class="collapse navbar-collapse" id="landing-nav">
                <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1 gz-nav-links">
                    <li class="nav-item"><a class="nav-link fw-medium" href="#paket"><i class="ti ti-target-arrow d-lg-none me-2"></i>Paket Soal</a></li>
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link fw-medium dropdown-toggle" href="{{ route('materi.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Materi</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('materi.twk') }}"><i class="ti ti-flag me-2"></i>Materi TWK</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.tiu') }}"><i class="ti ti-calculator me-2"></i>Materi TIU</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.tkp') }}"><i class="ti ti-user-heart me-2"></i>Materi TKP</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.kedinasan') }}"><i class="ti ti-school me-2"></i>Materi Kedinasan</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.lainnya') }}"><i class="ti ti-books me-2"></i>Lainnya</a></li>
                        </ul>
                    </li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.twk') }}"><i class="ti ti-flag me-2"></i>Materi TWK</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.tiu') }}"><i class="ti ti-calculator me-2"></i>Materi TIU</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.tkp') }}"><i class="ti ti-user-heart me-2"></i>Materi TKP</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.kedinasan') }}"><i class="ti ti-school me-2"></i>Materi Kedinasan</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.lainnya') }}"><i class="ti ti-books me-2"></i>Materi Lainnya</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('articles.index') }}"><i class="ti ti-news d-lg-none me-2"></i>Artikel</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="#jadwal"><i class="ti ti-calendar-event d-lg-none me-2"></i>Jadwal</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('donation') }}"><i class="ti ti-heart d-lg-none me-2"></i>Donasi</a></li>
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link fw-medium dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Lainnya</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#alur">Alur Belajar</a></li>
                            <li><a class="dropdown-item" href="#akses">Semua Gratis</a></li>
                            <li><a class="dropdown-item" href="#tanya-jawab">Tanya Jawab</a></li>
                            <li><a class="dropdown-item" href="#kontak">Kontak Kami</a></li>
                        </ul>
                    </li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="#alur"><i class="ti ti-route me-2"></i>Alur Belajar</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="#akses"><i class="ti ti-gift me-2"></i>Semua Gratis</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="#tanya-jawab"><i class="ti ti-help-circle me-2"></i>Tanya Jawab</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="#kontak"><i class="ti ti-mail me-2"></i>Kontak Kami</a></li>
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0 gz-nav-actions">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <i class="ti ti-dashboard me-1"></i> Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="ti ti-logout me-1"></i> Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill px-3 text-center">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-pill px-3 text-center">Daftar Gratis</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Announcement Banner CPNS 2026 --}}
    @php
        $cpnsDeadline = \Carbon\Carbon::create(2026, 12, 27, 23, 59, 59);
        $isCpnsOpen = now()->lessThanOrEqualTo($cpnsDeadline);
        $daysLeft = (int) now()->startOfDay()->diffInDays($cpnsDeadline->copy()->startOfDay(), false);
    @endphp
    @if ($isCpnsOpen)
        <div class="text-white py-2 text-center small fw-medium" style="background-color: #0f2932; border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
            <div class="container-xl d-flex flex-wrap justify-content-center align-items-center gap-2">
                <span class="badge fw-bold" style="background-color: #2dd4bf; color: #0f172a;">INFO CPNS 2026</span>
                <span style="color: rgba(255, 255, 255, 0.9);">Pendaftaran CPNS resmi dibuka hingga <strong class="text-white">27 Desember 2026</strong> ({{ $daysLeft === 0 ? 'Hari Terakhir!' : $daysLeft . ' hari lagi' }}) — Yuk kebut latihan SKD sekarang!</span>
            </div>
        </div>
    @endif
</div>
<div id="top-fixed-spacer" style="height: 68px;"></div>
<script>
    (function () {
        var nav = document.getElementById('top-fixed-nav');
        var spacer = document.getElementById('top-fixed-spacer');
        function sync() { if (nav && spacer) spacer.style.height = nav.offsetHeight + 'px'; }
        sync();
        window.addEventListener('resize', sync);
        var menu = document.getElementById('landing-nav');
        if (menu) {
            ['shown.bs.collapse','hidden.bs.collapse','show.bs.collapse','hide.bs.collapse'].forEach(function (ev) {
                menu.addEventListener(ev, function () { setTimeout(sync, 60); setTimeout(sync, 380); });
            });
            menu.querySelectorAll('a[href^="#"]').forEach(function (a) {
                a.addEventListener('click', function () {
                    if (window.innerWidth < 992 && menu.classList.contains('show')) {
                        var c = window.bootstrap && bootstrap.Collapse.getOrCreateInstance(menu);
                        if (c) c.hide();
                    }
                });
            });
        }
    })();
</script>

@if (session('success'))
    <div class="container-xl pt-3">
        <div class="alert alert-success alert-dismissible mb-0">
            {{ session('success') }}
            <a class="btn-close" data-bs-dismiss="alert"></a>
        </div>
    </div>
@endif

{{-- Hero Section (Dark Teal-Indigo Glassmorphism senada dengan Footer) --}}
<section class="py-5 gz-hero">
    <div class="container-xl py-4">
        {{-- Carousel banner ASN (gaya portal resmi, desain sendiri) --}}
        @php
            $heroSlides = [
                ['img' => 'images/hero-asn-1.webp', 'alt' => 'ASN pria dan wanita berhijab berseragam KORPRI menunjuk ke depan dengan latar peta Indonesia', 'title' => 'Siap Jadi ASN?', 'text' => 'Latihan CAT SKD seperti ujian asli, skor langsung keluar.', 'cta' => auth()->check() ? 'Mulai Latihan' : 'Daftar Gratis', 'url' => auth()->check() ? route('packages.index') : route('register')],
                ['img' => 'images/hero-asn-2.webp', 'alt' => 'ASN berseragam KORPRI membawa laptop dan buku dengan latar peta Indonesia', 'title' => 'Belajar Materi TWK TIU TKP', 'text' => 'Materi lengkap per bab, contoh soal dan pembahasannya.', 'cta' => 'Baca Materi', 'url' => route('materi.index')],
                ['img' => 'images/hero-asn-3.webp', 'alt' => 'Tiga ASN berseragam KORPRI memberi jempol dan melambai dengan latar peta Indonesia', 'title' => 'Tryout SKD & Kedinasan Gratis', 'text' => '110 soal acak anti-berulang, timer CAT, peringkat peserta.', 'cta' => 'Lihat Paket Soal', 'url' => auth()->check() ? route('packages.index') : route('register')],
            ];
        @endphp
        <div class="gz-carousel mb-4" id="heroCarousel" aria-roledescription="carousel" aria-label="Banner CATCPNS">
            <div class="gz-carousel-track">
                @foreach ($heroSlides as $i => $slide)
                    <div class="gz-carousel-slide{{ $i === 0 ? ' is-active' : '' }}" role="group" aria-roledescription="slide" aria-label="{{ $i + 1 }} dari {{ count($heroSlides) }}" @if ($i !== 0) aria-hidden="true" @endif>
                        <img src="{{ asset($slide['img']) }}" alt="{{ $slide['alt'] }}" width="1400" height="666" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif>
                        <div class="gz-carousel-caption">
                            <div class="gz-carousel-title">{{ $slide['title'] }}</div>
                            <p class="gz-carousel-text">{{ $slide['text'] }}</p>
                            <a href="{{ $slide['url'] }}" class="btn btn-pill fw-semibold gz-cta gz-carousel-cta" @if ($i !== 0) tabindex="-1" @endif>{{ $slide['cta'] }} <i class="ti ti-arrow-right ms-1"></i></a>
                        </div>
                    </div>
                @endforeach
            </div>
            <button type="button" class="gz-carousel-arrow gz-carousel-prev" aria-label="Slide sebelumnya"><i class="ti ti-chevron-left"></i></button>
            <button type="button" class="gz-carousel-arrow gz-carousel-next" aria-label="Slide berikutnya"><i class="ti ti-chevron-right"></i></button>
            <div class="gz-carousel-dots" role="tablist" aria-label="Pilih slide">
                @foreach ($heroSlides as $i => $slide)
                    <button type="button" class="gz-carousel-dot{{ $i === 0 ? ' is-active' : '' }}" data-slide="{{ $i }}" aria-label="Ke slide {{ $i + 1 }}: {{ $slide['title'] }}"></button>
                @endforeach
            </div>
        </div>
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="gz-chip mb-3">Latihan CAT SKD CPNS</span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Latihan SKD, <span class="gz-grad-text">skor langsung keluar.</span>
                </h1>
                <p class="fs-3 mb-4" style="color: rgba(255, 255, 255, 0.78);">
                    {{ $stats['packages'] }} paket TWK, TIU, TKP &amp; SKD gabungan. Timer CAT, pembahasan, peringkat. Gas latihan hari ini.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-6 col-sm-3 col-lg-6">
                        <div class="card card-sm gz-stat h-100">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Total Paket</div>
                                <div class="h2 mb-0 tabular-nums" style="color:#a3e635;">{{ $stats['packages'] }} Paket</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">SKD, TWK, TIU &amp; TKP</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-6">
                        <div class="card card-sm gz-stat h-100">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Total Bank Soal</div>
                                <div class="h2 mb-0 text-white tabular-nums">{{ number_format($stats['questions'], 0, ',', '.') }} Soal</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Sesuai kisi-kisi BKN</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-6">
                        <div class="card card-sm gz-stat h-100">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Mode Ujian</div>
                                <div class="h3 mb-0" style="color:#a3e635;">CAT Timer</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Auto-save jawaban</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3 col-lg-6">
                        <div class="card card-sm gz-stat h-100">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Evaluasi</div>
                                <div class="h3 mb-0 text-white">Instan</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Skor PG &amp; Peringkat</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('packages.index') }}" class="btn btn-lg fw-semibold px-4 btn-pill gz-cta">
                            <i class="ti ti-player-play me-2"></i> Mulai Latihan Sekarang
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-lg btn-pill px-4 gz-ghost">
                            Lihat Progres Saya
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lg fw-semibold px-4 btn-pill gz-cta">
                            <i class="ti ti-user-plus me-2"></i> Daftar &amp; Mulai Latihan
                        </a>
                        <a href="#alur" class="btn btn-lg btn-pill px-4 gz-ghost">
                            Lihat Alur Belajar
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5 text-center">
                <figure class="gz-hero-asn">
                    <img src="{{ asset('images/asn-korpri.webp') }}?v={{ @filemtime(public_path('images/asn-korpri.webp')) ?: '2' }}" alt="ASN pria dan wanita berhijab berseragam batik KORPRI biru" width="840" height="630" fetchpriority="high">
                </figure>
            </div>
        </div>
    </div>
</section>

{{-- Section #alur (mirip skorasn.id/#alur) --}}
<section id="alur" class="py-5 bg-white">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-azure-lt text-azure mb-2">ALUR PENGGUNAAN</span>
            <h2 class="h1 fw-bold">4 Langkah Mudah Latihan SKD CPNS</h2>
            <p class="text-secondary fs-4 mx-auto" style="max-width: 640px;">
                Mulai dari membuat akun hingga menemukan topik yang paling perlu ditingkatkan, semuanya tersusun ringkas.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-primary-subtle shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar bg-primary text-white fw-bold">1</span>
                            <i class="ti ti-user-check fs-1 text-primary opacity-75"></i>
                        </div>
                        <h3 class="card-title fw-bold">Daftar Gratis</h3>
                        <p class="text-secondary mb-0">
                            Buat akun atau masuk dalam hitungan detik untuk menyimpan seluruh riwayat skor dan progres latihan Anda.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-indigo-subtle shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar bg-indigo text-white fw-bold">2</span>
                            <i class="ti ti-edit fs-1 text-indigo opacity-75"></i>
                        </div>
                        <h3 class="card-title fw-bold">Kerjakan Tryout</h3>
                        <p class="text-secondary mb-0">
                            Pilih paket TWK, TIU, atau TKP (30 soal/paket). Gunakan mode CAT ber-timer atau mode santai dengan navigasi nomor &amp; ragu-ragu.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-teal-subtle shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar bg-teal text-white fw-bold">3</span>
                            <i class="ti ti-chart-bar fs-1 text-teal opacity-75"></i>
                        </div>
                        <h3 class="card-title fw-bold">Lihat Skor</h3>
                        <p class="text-secondary mb-0">
                            Setelah selesai, sistem langsung menampilkan total skor, status kelulusan ambang batas, dan rincian per sub-topik.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border-azure-subtle shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="avatar bg-azure text-white fw-bold">4</span>
                            <i class="ti ti-target-arrow fs-1 text-azure opacity-75"></i>
                        </div>
                        <h3 class="card-title fw-bold">Latih Bagian Lemah</h3>
                        <p class="text-secondary mb-0">
                            Pelajari pembahasan lengkap tiap soal dan pantau rekomendasi topik terlemah di Dashboard untuk latihan ulang yang lebih fokus.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section Paket Soal --}}
<section id="paket" class="py-5 bg-light border-top border-bottom">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-indigo-lt text-indigo mb-2">STRUKTUR PAKET</span>
            <h2 class="h1 fw-bold">{{ $stats['packages'] }} Paket Soal Terstruktur ({{ number_format($stats['questions'], 0, ',', '.') }} Soal)</h2>
            <p class="text-secondary fs-4">Masing-masing kategori berisi {{ $stats['twk_packages'] }} paket latihan (30 soal per paket) lengkap dengan pembahasan dan peringkat.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-status-top bg-azure"></div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-azure text-white">TWK</span>
                            <span class="text-secondary small">{{ $stats['twk_packages'] }} Paket • 300 Soal</span>
                        </div>
                        <h3 class="card-title fw-bold">Tes Wawasan Kebangsaan</h3>
                        <p class="text-secondary">
                            Mencakup Pancasila, UUD 1945, Bhinneka Tunggal Ika, NKRI &amp; Sejarah, Integritas, serta Bahasa Indonesia.
                        </p>
                        <ul class="list-unstyled text-secondary small mb-0">
                            <li><i class="ti ti-check text-azure me-1"></i> Benar +5, Salah/Kosong 0</li>
                            <li><i class="ti ti-check text-azure me-1"></i> Ambang batas: 65 / 150</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-status-top bg-indigo"></div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-indigo text-white">TIU</span>
                            <span class="text-secondary small">{{ $stats['tiu_packages'] }} Paket • 300 Soal</span>
                        </div>
                        <h3 class="card-title fw-bold">Tes Intelegensia Umum</h3>
                        <p class="text-secondary">
                            Mencakup Sinonim/Antonim, Analogi Verbal, Silogisme, Deret Angka, Aritmatika, dan Penalaran Analitis.
                        </p>
                        <ul class="list-unstyled text-secondary small mb-0">
                            <li><i class="ti ti-check text-indigo me-1"></i> Benar +5, Salah/Kosong 0</li>
                            <li><i class="ti ti-check text-indigo me-1"></i> Ambang batas: 70 / 150</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-status-top bg-teal"></div>
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="badge bg-teal text-white">TKP</span>
                            <span class="text-secondary small">{{ $stats['tkp_packages'] }} Paket • 300 Soal</span>
                        </div>
                        <h3 class="card-title fw-bold">Tes Karakteristik Pribadi</h3>
                        <p class="text-secondary">
                            Mencakup Pelayanan Publik, Jejaring Kerja, Sosial Budaya, TIK, Profesionalisme, dan Anti Radikalisme.
                        </p>
                        <ul class="list-unstyled text-secondary small mb-0">
                            <li><i class="ti ti-check text-teal me-1"></i> Skala Poin 1 sampai 5 per opsi</li>
                            <li><i class="ti ti-check text-teal me-1"></i> Ambang batas: 110 / 150</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Semua gratis, didukung iklan --}}
<section id="akses" class="py-5 bg-white border-bottom">
    <div class="container-xl py-3 text-center">
        <span class="badge bg-primary-lt text-primary mb-2">100% GRATIS</span>
        <h2 class="h1 fw-bold">Semua Paket, Semua Fitur. Gratis.</h2>
        <p class="text-secondary fs-4 mb-4">TWK, TIU, TKP, SKD gabungan, pembahasan, analisis, dan peringkat. Tanpa bayar, tanpa upgrade.</p>
        <a href="{{ route('register') }}" class="btn btn-primary btn-pill px-4">Daftar &amp; Mulai Gratis</a>
        <div class="small text-secondary mt-3">Didukung iklan singkat tiap {{ \App\Support\AppSettings::adInterval() }} soal.</div>
        @include('partials.adsense-slot', ['placement' => 'landing'])
    </div>
</section>

{{-- Section Artikel Terbaru --}}
@if (!empty($latestArticles) && $latestArticles->isNotEmpty())
<section id="artikel" class="py-5 bg-white border-bottom">
    <div class="container-xl py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="badge gz-section-badge mb-2">ARTIKEL</span>
                <h2 class="h1 fw-bold mb-1">Bacaan Seru Buat Pejuang ASN</h2>
                <p class="text-secondary fs-4 mb-0">Info seleksi, tips belajar, karier, beasiswa, dan penyemangat.</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-primary btn-pill px-4">
                Semua Artikel <i class="ti ti-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach ($latestArticles as $article)
                <div class="col-md-4">
                    @include('articles.partials.card', ['article' => $article])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Section Jadwal Seleksi CPNS --}}
@php
    $cpnsSchedule = [
        ['title' => 'Pengumuman Lowongan', 'date' => '25 Nov – 9 Des 2026', 'end' => '2026-12-09', 'icon' => 'ti-speakerphone'],
        ['title' => 'Pendaftaran', 'date' => '27 Nov – 27 Des 2026', 'end' => '2026-12-27', 'icon' => 'ti-clipboard-check'],
        ['title' => 'Pengumuman Hasil Seleksi Administrasi', 'date' => '5 – 8 Jan 2027', 'end' => '2027-01-08', 'icon' => 'ti-file-check'],
        ['title' => 'Masa Sanggah Administrasi', 'date' => '9 – 11 Jan 2027', 'end' => '2027-01-11', 'icon' => 'ti-alert-circle'],
        ['title' => 'Pengumuman Pasca Sanggah Administrasi', 'date' => '14 – 16 Jan 2027', 'end' => '2027-01-16', 'icon' => 'ti-bullhorn'],
        ['title' => 'Pengumuman Jadwal SKD/Selkom', 'date' => '27 Jan – 1 Feb 2027', 'end' => '2027-02-01', 'icon' => 'ti-calendar-event'],
        ['title' => 'Pelaksanaan SKD/Selkom', 'date' => '2 – 21 Feb 2027', 'end' => '2027-02-21', 'icon' => 'ti-device-laptop'],
        ['title' => 'Pengumuman Hasil SKD/Selkom', 'date' => '1 – 7 Mar 2027', 'end' => '2027-03-07', 'icon' => 'ti-award'],
        ['title' => 'Pengumuman Jadwal SKB/SKT/SKTT', 'date' => '24 – 29 Mar 2027', 'end' => '2027-03-29', 'icon' => 'ti-calendar-time'],
        ['title' => 'Pelaksanaan SKB CAT/SKT CAT/SKTT CAT Metode CAT', 'date' => '30 Mar – 6 Apr 2027', 'end' => '2027-04-06', 'icon' => 'ti-edit'],
        ['title' => 'Pelaksanaan SKB Tambahan/SKT non CAT/SKTT non CAT', 'date' => '3 – 12 Apr 2027', 'end' => '2027-04-12', 'icon' => 'ti-checklist'],
        ['title' => 'Pengumuman Pra Sanggah Hasil Integrasi Akhir', 'date' => '15 – 20 Apr 2027', 'end' => '2027-04-20', 'icon' => 'ti-file-analytics'],
        ['title' => 'Masa Sanggah Hasil Integrasi Akhir', 'date' => '21 – 23 Apr 2027', 'end' => '2027-04-23', 'icon' => 'ti-message-report'],
        ['title' => 'Pengumuman Pasca Sanggah Hasil Integrasi Akhir', 'date' => '29 Apr – 2 Mei 2027', 'end' => '2027-05-02', 'icon' => 'ti-rosette-discount-check'],
        ['title' => 'Pengisian DRH', 'date' => '3 – 17 Mei 2027', 'end' => '2027-05-17', 'icon' => 'ti-folder-check'],
    ];
    $todayStr = now('Asia/Jakarta')->toDateString();
@endphp
<section id="jadwal" class="py-5 bg-light border-bottom">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-azure-lt text-azure px-3 py-2 rounded-pill mb-2">LINIMASA SELEKSI</span>
            <h2 class="h1 fw-bold mb-2">Jadwal Seleksi CPNS 2026 / 2027</h2>
            <p class="text-secondary mb-0">Pantau setiap tahapan agar persiapan latihan CAT SKD Anda tetap tepat waktu.</p>
        </div>

        <div class="card border shadow-sm">
            <div class="card-body p-3 p-md-4">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-5 g-3">
                    @foreach ($cpnsSchedule as $idx => $stage)
                        @php $isDone = $todayStr > $stage['end']; @endphp
                        <div class="col">
                            <div class="h-100 rounded-3 border p-3 text-center bg-white d-flex flex-column align-items-center justify-content-between position-relative">
                                <span class="position-absolute top-0 end-0 m-2 badge rounded-pill {{ $isDone ? 'bg-success text-white' : 'bg-secondary-lt text-secondary' }}" title="{{ $isDone ? 'Tahap selesai' : 'Tahap berikutnya' }}">
                                    <i class="ti {{ $isDone ? 'ti-check' : 'ti-clock' }}"></i>
                                </span>
                                <div class="d-inline-flex align-items-center justify-content-center rounded-3 border border-info-subtle bg-azure-lt text-azure mb-2" style="width: 52px; height: 52px;">
                                    <i class="ti {{ $stage['icon'] }} fs-2"></i>
                                </div>
                                <div class="fw-semibold text-primary small mb-1" style="line-height: 1.35;">
                                    {{ $idx + 1 }}. {{ $stage['title'] }}
                                </div>
                                <div class="text-danger fw-semibold" style="font-size: 12px;">
                                    {{ $stage['date'] }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4 small text-secondary">
                    Jadwal resmi &amp; pengumuman final tetap mengacu pada portal <a href="https://sscasn.bkn.go.id" target="_blank" rel="noopener" class="fw-semibold">sscasn.bkn.go.id</a>.
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section Tanya Jawab --}}
<section id="tanya-jawab" class="py-5 bg-white border-bottom">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-teal-lt text-teal mb-2">TANYA JAWAB</span>
            <h2 class="h1 fw-bold">Pertanyaan yang Sering Diajukan</h2>
        </div>

        <div class="mx-auto" style="max-width: 820px;">
            <div class="accordion" id="faq-accordion">
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-1">
                            Apakah soal di CATCPNS sesuai kisi-kisi resmi BKN?
                        </button>
                    </h2>
                    <div id="faq-1" class="accordion-collapse collapse show" data-bs-parent="#faq-accordion">
                        <div class="accordion-body text-secondary">
                            Ya. Seluruh soal disusun mengikuti kisi-kisi resmi SKD (TWK, TIU, TKP BerAKHLAK) dengan model penalaran HOTS dan pembobotan skor standar CAT.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-2">
                            Bagaimana jika koneksi internet putus atau browser tertutup saat ujian?
                        </button>
                    </h2>
                    <div id="faq-2" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                        <div class="accordion-body text-secondary">
                            Setiap pilihan jawaban dan tanda ragu-ragu otomatis tersimpan ke database MySQL. Anda dapat membuka kembali paket yang sama untuk melanjutkan selama sisa waktu masih ada.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq-3">
                            Apakah aplikasi ini situs resmi BKN atau KemenPANRB?
                        </button>
                    </h2>
                    <div id="faq-3" class="accordion-collapse collapse" data-bs-parent="#faq-accordion">
                        <div class="accordion-body text-secondary">
                            Bukan. CATCPNS adalah platform latihan mandiri independen untuk membantu persiapan menghadapi seleksi SKD berbasis CAT. Pendaftaran resmi CASN tetap melalui portal SSCASN BKN.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Kontak Kami --}}
<section id="kontak" class="py-5 bg-light">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-indigo-lt text-indigo px-3 py-2 rounded-pill mb-2">Kontak Kami</span>
            <h2 class="h1 fw-bold mb-2">Hubungi PT. Mikayla Indo Teknologi</h2>
            <p class="text-secondary mb-0">Ada pertanyaan, masukan, atau kerja sama? Silakan hubungi kami.</p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="card h-100 border shadow-sm">
                    <div class="card-body p-4 d-flex flex-column justify-content-between gap-4">
                        <div>
                            <h3 class="h4 fw-bold mb-3">Informasi Kantor</h3>

                            <div class="d-flex gap-3 mb-3">
                                <span class="avatar avatar-sm bg-primary-lt text-primary rounded flex-shrink-0">
                                    <i class="ti ti-map-pin"></i>
                                </span>
                                <div>
                                    <div class="small text-secondary fw-medium">Alamat Kantor</div>
                                    <div class="fw-medium">{{ $contact['address'] ?: 'Belum diatur oleh admin.' }}</div>
                                </div>
                            </div>

                            <div class="d-flex gap-3 mb-3">
                                <span class="avatar avatar-sm bg-green-lt text-green rounded flex-shrink-0">
                                    <i class="ti ti-brand-whatsapp"></i>
                                </span>
                                <div>
                                    <div class="small text-secondary fw-medium">WhatsApp Kantor</div>
                                    @if (!empty($contact['whatsapp']))
                                        <a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="fw-semibold text-success text-decoration-none">
                                            +{{ $contact['whatsapp'] }} <i class="ti ti-external-link ms-1"></i>
                                        </a>
                                    @else
                                        <div class="text-secondary">Belum diatur oleh admin.</div>
                                    @endif
                                </div>
                            </div>

                            @php
                                $socials = array_filter([
                                    ['url' => $contact['instagram'] ?? '', 'label' => 'Instagram', 'icon' => 'ti-brand-instagram', 'btn' => 'btn-outline-pink'],
                                    ['url' => $contact['facebook'] ?? '', 'label' => 'Facebook', 'icon' => 'ti-brand-facebook', 'btn' => 'btn-outline-primary'],
                                    ['url' => $contact['tiktok'] ?? '', 'label' => 'TikTok', 'icon' => 'ti-brand-tiktok', 'btn' => 'btn-outline-dark'],
                                    ['url' => $contact['youtube'] ?? '', 'label' => 'YouTube', 'icon' => 'ti-brand-youtube', 'btn' => 'btn-outline-danger'],
                                ], fn ($s) => !empty($s['url']));
                            @endphp

                            <div>
                                <div class="small text-secondary fw-medium mb-2">Sosial Media</div>
                                @if (!empty($socials))
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($socials as $soc)
                                            <a href="{{ $soc['url'] }}" target="_blank" rel="noopener" class="btn btn-sm {{ $soc['btn'] }} btn-pill">
                                                <i class="ti {{ $soc['icon'] }} me-1"></i>{{ $soc['label'] }}
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-secondary small">Belum ada tautan sosial media.</div>
                                @endif
                            </div>
                        </div>

                        @if (!empty($contact['whatsapp']))
                            <a href="https://wa.me/{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-success btn-pill w-100">
                                <i class="ti ti-brand-whatsapp me-1"></i> Chat WhatsApp Kantor
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card h-100 border shadow-sm overflow-hidden">
                    @if (!empty($contact['maps_embed']))
                        <iframe src="{{ $contact['maps_embed'] }}"
                                style="border:0; width:100%; min-height: 340px; height: 100%;"
                                allowfullscreen="" loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Peta Lokasi Kantor PT. Mikayla Indo Teknologi"></iframe>
                    @else
                        <div class="card-body d-flex flex-column align-items-center justify-content-center text-center text-secondary p-5" style="min-height: 340px;">
                            <i class="ti ti-map-2 fs-1 mb-2 text-primary"></i>
                            <div class="fw-semibold text-dark">Peta Lokasi Belum Dipasang</div>
                            <div class="small">Admin dapat menempelkan embed Google Maps di Pengaturan Integrasi.</div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Banner & Footer Berwarna (Apple Dark Indigo-Teal Palette, berbeda dari navy-kuning) --}}
<section class="py-5 gz-dark">
    <div class="container-xl py-2">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold text-white mb-1">Siap gas SKD?</h2>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.72);">
                    Semua paket gratis. Lihat skormu sekarang.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @auth
                    <a href="{{ route('packages.index') }}" class="btn btn-lg fw-semibold px-4" style="background-color: #2dd4bf; color: #0f172a; border-radius: 12px;">
                        Mulai Latihan Sekarang <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-lg fw-semibold px-4" style="background-color: #2dd4bf; color: #0f172a; border-radius: 12px;">
                        Coba Simulasi Gratis
                    </a>
                @endauth
            </div>
        </div>
    </div>
</section>

<footer class="footer py-5 gz-footer">
    <div class="container-xl">
        <div class="row g-4 pb-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="avatar avatar-sm rounded" style="background-color: rgba(45, 212, 191, 0.16); color: #2dd4bf;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
                    </span>
                    <span class="fw-bold fs-3 text-white">CAT<span style="color:#a3e635;">CPNS</span></span>
                </div>
                <p class="small mb-2" style="color: rgba(255, 255, 255, 0.75);">
                    Platform latihan CAT SKD CPNS mandiri (TWK, TIU, TKP &amp; SKD Gabungan).
                </p>
                <p class="small mb-0" style="color: rgba(255, 255, 255, 0.55);">
                    CATCPNS bukan situs resmi BKN atau KemenPANRB.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <div class="fw-bold mb-3 small text-uppercase" style="color: #2dd4bf; letter-spacing: 0.06em;">Simulasi</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="#alur" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Alur Belajar</a></li>
                    <li><a href="#paket" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Paket Soal</a></li>
                    <li><a href="#akses" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Semua Gratis</a></li>
                    <li><a href="#tanya-jawab" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Tanya Jawab</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-2">
                <div class="fw-bold mb-3 small text-uppercase" style="color: #2dd4bf; letter-spacing: 0.06em;">Kategori</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('packages.index', ['category' => 'SKD']) }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">SKD Gabungan</a></li>
                    <li><a href="{{ route('packages.index', ['category' => 'TWK']) }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Paket TWK</a></li>
                    <li><a href="{{ route('packages.index', ['category' => 'TIU']) }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Paket TIU</a></li>
                    <li><a href="{{ route('packages.index', ['category' => 'TKP']) }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Paket TKP</a></li>
                </ul>
            </div>

            <div class="col-12 col-lg-3">
                <div class="fw-bold mb-3 small text-uppercase" style="color: #2dd4bf; letter-spacing: 0.06em;">Akun</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="{{ route('register') }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Daftar Gratis</a></li>
                    <li><a href="{{ route('login') }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Masuk</a></li>
                    <li><a href="{{ route('auth.google') }}" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Masuk dengan Google</a></li>
                </ul>
            </div>
        </div>

        <div class="pb-4" style="color: rgba(255, 255, 255, 0.88);">
            @include('partials.visitor-footer')
        </div>

        <div class="pt-4 d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="border-top: 1px solid rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.72);">
            <div>&copy; {{ date('Y') }} PT. Mikayla Indo Teknologi. Hak Cipta Dilindungi.</div>
            <div class="d-flex flex-wrap gap-3">
                <a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.78);">Privacy Policy</a>
                <a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.78);">Terms of Service</a>
                <a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.78);">Refund Policy</a>
            </div>
        </div>
    </div>
</footer>
@include('partials.mobile-bottom-nav')
<script>
(function () {
    var root = document.getElementById('heroCarousel');
    if (!root) return;
    var slides = Array.prototype.slice.call(root.querySelectorAll('.gz-carousel-slide'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.gz-carousel-dot'));
    if (slides.length < 2) return;
    var index = 0, timer = null;
    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function show(next) {
        index = (next + slides.length) % slides.length;
        slides.forEach(function (slide, i) {
            var active = i === index;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            var cta = slide.querySelector('.gz-carousel-cta');
            if (cta) cta.tabIndex = active ? 0 : -1;
        });
        dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === index); });
    }
    function stop() { if (timer) { clearInterval(timer); timer = null; } }
    function start() {
        stop();
        if (!reduced && !document.hidden) timer = setInterval(function () { show(index + 1); }, 5000);
    }
    root.querySelector('.gz-carousel-prev').addEventListener('click', function () { show(index - 1); start(); });
    root.querySelector('.gz-carousel-next').addEventListener('click', function () { show(index + 1); start(); });
    dots.forEach(function (dot) {
        dot.addEventListener('click', function () { show(parseInt(dot.dataset.slide, 10)); start(); });
    });
    root.addEventListener('mouseenter', stop);
    root.addEventListener('mouseleave', start);
    root.addEventListener('focusin', stop);
    root.addEventListener('focusout', start);
    document.addEventListener('visibilitychange', function () { document.hidden ? stop() : start(); });

    var startX = null, startY = null;
    root.addEventListener('touchstart', function (e) {
        stop();
        startX = e.changedTouches[0].clientX;
        startY = e.changedTouches[0].clientY;
    }, { passive: true });
    root.addEventListener('touchend', function (e) {
        if (startX !== null) {
            var dx = e.changedTouches[0].clientX - startX;
            var dy = e.changedTouches[0].clientY - startY;
            if (Math.abs(dx) > 45 && Math.abs(dx) > Math.abs(dy)) show(index + (dx < 0 ? 1 : -1));
        }
        startX = startY = null;
        start();
    }, { passive: true });
    start();
})();
</script>
@endsection
