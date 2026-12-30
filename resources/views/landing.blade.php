@extends('layouts.guest')

@section('title', 'Simulasi CAT SKD CPNS')

@section('content')
<div class="sticky-top" style="z-index: 1030;">
    <header class="navbar navbar-expand-md apple-navbar">
        <div class="container-xl">
            <a href="{{ route('landing') }}" class="navbar-brand text-decoration-none d-flex align-items-center gap-2">
                <span class="avatar avatar-sm bg-primary text-white rounded">
                    <i class="ti ti-award"></i>
                </span>
                <span class="fw-bold text-dark">Simulasi<span class="text-primary">CPNS</span></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#landing-nav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="landing-nav">
                <ul class="navbar-nav me-auto ms-md-4 gap-md-2">
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#alur">Alur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#paket">Paket Soal</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#akses">Akses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium" href="#tanya-jawab">Tanya Jawab</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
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
                        <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill px-3">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-pill px-3">Daftar Gratis</a>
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

@if (session('success'))
    <div class="container-xl pt-3">
        <div class="alert alert-success alert-dismissible mb-0">
            {{ session('success') }}
            <a class="btn-close" data-bs-dismiss="alert"></a>
        </div>
    </div>
@endif

{{-- Hero Section (Dark Teal-Indigo Glassmorphism senada dengan Footer) --}}
<section class="py-5 text-white" style="background: radial-gradient(circle at 85% 20%, rgba(45, 212, 191, 0.18), transparent 45%), linear-gradient(135deg, #0b1922 0%, #0f2932 52%, #172554 100%);">
    <div class="container-xl py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge mb-3 px-3 py-2 fw-semibold" style="background-color: rgba(45, 212, 191, 0.16); color: #2dd4bf; border: 1px solid rgba(45, 212, 191, 0.35);">
                    <i class="ti ti-sparkles me-1"></i> Simulasi CAT SKD CPNS Resmi BKN
                </span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Latihan SKD CPNS Lebih Terarah, Skor &amp; Pembahasan Langsung Muncul
                </h1>
                <p class="fs-3 mb-4" style="color: rgba(255, 255, 255, 0.78);">
                    Tersedia <strong class="text-white">{{ $stats['skd_packages'] }} Paket SKD Gabungan (110 soal)</strong> serta <strong class="text-white">{{ $stats['twk_packages'] }} Paket TWK</strong>, <strong class="text-white">{{ $stats['tiu_packages'] }} Paket TIU</strong>, dan <strong class="text-white">{{ $stats['tkp_packages'] }} Paket TKP</strong> lengkap dengan timer CAT, evaluasi passing grade 3 subtes, dan peringkat peserta.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('packages.index') }}" class="btn btn-lg fw-semibold px-4 btn-pill" style="background-color: #2dd4bf; color: #0f172a;">
                            <i class="ti ti-player-play me-2"></i> Mulai Latihan Sekarang
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-lg btn-pill px-4 text-white" style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.25);">
                            Lihat Progres Saya
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lg fw-semibold px-4 btn-pill" style="background-color: #2dd4bf; color: #0f172a;">
                            <i class="ti ti-user-plus me-2"></i> Daftar &amp; Mulai Latihan
                        </a>
                        <a href="#alur" class="btn btn-lg btn-pill px-4 text-white" style="background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.25);">
                            Lihat Alur Belajar
                        </a>
                    @endauth
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="card card-sm text-white" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Total Paket</div>
                                <div class="h1 mb-0 tabular-nums" style="color: #2dd4bf;">{{ $stats['packages'] }} Paket</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">SKD, TWK, TIU &amp; TKP</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm text-white" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Total Bank Soal</div>
                                <div class="h1 mb-0 text-white tabular-nums">{{ number_format($stats['questions'], 0, ',', '.') }} Soal</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Sesuai kisi-kisi BKN</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm text-white" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Mode Ujian</div>
                                <div class="h2 mb-0" style="color: #2dd4bf;">CAT Timer</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Auto-save jawaban</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card card-sm text-white" style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.15);">
                            <div class="card-body">
                                <div class="small" style="color: rgba(255, 255, 255, 0.7);">Evaluasi</div>
                                <div class="h2 mb-0 text-white">Instan</div>
                                <div class="small mt-1" style="color: rgba(255, 255, 255, 0.6);">Skor PG &amp; Peringkat</div>
                            </div>
                        </div>
                    </div>
                </div>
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

{{-- Section Akses Latihan (Orisinal, terinspirasi struktur paket akses) --}}
<section id="akses" class="py-5 bg-white border-bottom">
    <div class="container-xl py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary-lt text-primary mb-2">AKSES LATIHAN</span>
            <h2 class="h1 fw-bold">Pilih Mode Latihan Sesuai Targetmu</h2>
            <p class="text-secondary fs-4">Akses sekali untuk latihan mandiri tanpa langganan bulanan.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card apple-card-hover h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="text-secondary small fw-semibold mb-1">PEMULA</div>
                        <h3 class="h2 fw-bold mb-1">Gratis Mandiri</h3>
                        <div class="display-6 fw-bold text-dark mb-3">Rp0</div>
                        <ul class="list-unstyled text-secondary small mb-4 d-flex flex-column gap-2">
                            <li><i class="ti ti-check text-success me-1"></i> Akses simulasi CAT ber-timer</li>
                            <li><i class="ti ti-check text-success me-1"></i> Skor &amp; status ambang batas</li>
                            <li><i class="ti ti-check text-success me-1"></i> Peringkat peserta langsung</li>
                            <li><i class="ti ti-check text-success me-1"></i> Daftar cepat dengan Google</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-pill mt-auto w-100">Mulai Gratis</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card apple-card-hover h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="text-secondary small fw-semibold mb-1">LATIHAN RUTIN</div>
                        <h3 class="h2 fw-bold mb-1">Fokus TWK/TIU/TKP</h3>
                        <div class="display-6 fw-bold text-dark mb-3">Rp15.000</div>
                        <ul class="list-unstyled text-secondary small mb-4 d-flex flex-column gap-2">
                            <li><i class="ti ti-check text-success me-1"></i> Pembahasan lengkap semua nomor</li>
                            <li><i class="ti ti-check text-success me-1"></i> Filter soal salah &amp; benar</li>
                            <li><i class="ti ti-check text-success me-1"></i> Analisis sub-topik terlemah</li>
                            <li><i class="ti ti-check text-success me-1"></i> Riwayat skor tersimpan rapi</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary btn-pill mt-auto w-100">Pilih Fokus</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card apple-card-hover h-100 border-primary">
                    <div class="card-status-top bg-primary"></div>
                    <div class="card-body d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-primary small fw-semibold">REKOMENDASI</span>
                            <span class="badge bg-primary text-white">Populer</span>
                        </div>
                        <h3 class="h2 fw-bold mb-1">Pejuang SKD</h3>
                        <div class="display-6 fw-bold text-primary mb-3">Rp35.000</div>
                        <ul class="list-unstyled text-secondary small mb-4 d-flex flex-column gap-2">
                            <li><i class="ti ti-check text-primary me-1"></i> Seluruh {{ $stats['packages'] }} paket ({{ number_format($stats['questions'], 0, ',', '.') }} soal)</li>
                            <li><i class="ti ti-check text-primary me-1"></i> Soal HOTS sesuai kisi-kisi BKN</li>
                            <li><i class="ti ti-check text-primary me-1"></i> Leaderboard nasional peserta</li>
                            <li><i class="ti ti-check text-primary me-1"></i> Ulangi paket kapan saja</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-pill mt-auto w-100">Pilih Pejuang SKD</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-lg-3">
                <div class="card apple-card-hover h-100">
                    <div class="card-body d-flex flex-column">
                        <div class="text-indigo small fw-semibold mb-1">LENGKAP + ADMIN</div>
                        <h3 class="h2 fw-bold mb-1">Komplit Pro</h3>
                        <div class="display-6 fw-bold text-dark mb-3">Rp59.000</div>
                        <ul class="list-unstyled text-secondary small mb-4 d-flex flex-column gap-2">
                            <li><i class="ti ti-check text-indigo me-1"></i> Semua fitur Pejuang SKD</li>
                            <li><i class="ti ti-check text-indigo me-1"></i> Kelola &amp; tambah bank soal sendiri</li>
                            <li><i class="ti ti-check text-indigo me-1"></i> Monitoring peserta (Panel Admin)</li>
                            <li><i class="ti ti-check text-indigo me-1"></i> Akses penuh hingga hari ujian</li>
                        </ul>
                        <a href="{{ route('register') }}" class="btn btn-outline-indigo btn-pill mt-auto w-100">Pilih Komplit Pro</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Section Tanya Jawab --}}
<section id="tanya-jawab" class="py-5 bg-light border-bottom">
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
                            Apakah soal di SimulasiCPNS sesuai kisi-kisi resmi BKN?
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
                            Bukan. SimulasiCPNS adalah platform latihan mandiri independen untuk membantu persiapan menghadapi seleksi SKD berbasis CAT. Pendaftaran resmi CASN tetap melalui portal SSCASN BKN.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CTA Banner & Footer Berwarna (Apple Dark Indigo-Teal Palette, berbeda dari navy-kuning) --}}
<section class="py-5 text-white" style="background: linear-gradient(135deg, #0f2932 0%, #172554 100%); border-bottom: 1px solid rgba(255, 255, 255, 0.1);">
    <div class="container-xl py-2">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <h2 class="display-6 fw-bold text-white mb-1">Siap Uji Kemampuan SKD Sekarang?</h2>
                <p class="mb-0" style="color: rgba(255, 255, 255, 0.72);">
                    Mulai dari satu paket latihan gratis dan lihat langsung skor passing grade Anda.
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

<footer class="footer py-5 text-white" style="background-color: #0b1922;">
    <div class="container-xl">
        <div class="row g-4 pb-4">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="avatar avatar-sm rounded" style="background-color: rgba(45, 212, 191, 0.16); color: #2dd4bf;">
                        <i class="ti ti-award"></i>
                    </span>
                    <span class="fw-bold fs-3 text-white">Simulasi<span style="color: #2dd4bf;">CPNS</span></span>
                </div>
                <p class="small mb-2" style="color: rgba(255, 255, 255, 0.75);">
                    Platform latihan CAT SKD CPNS mandiri (TWK, TIU, TKP &amp; SKD Gabungan).
                </p>
                <p class="small mb-0" style="color: rgba(255, 255, 255, 0.55);">
                    SimulasiCPNS bukan situs resmi BKN atau KemenPANRB.
                </p>
            </div>

            <div class="col-6 col-lg-2">
                <div class="fw-bold mb-3 small text-uppercase" style="color: #2dd4bf; letter-spacing: 0.06em;">Simulasi</div>
                <ul class="list-unstyled small d-flex flex-column gap-2 mb-0">
                    <li><a href="#alur" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Alur Belajar</a></li>
                    <li><a href="#paket" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Paket Soal</a></li>
                    <li><a href="#akses" class="text-decoration-none" style="color: rgba(255, 255, 255, 0.85);">Pilihan Akses</a></li>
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

        <div class="pt-4 d-flex flex-wrap justify-content-between align-items-center gap-2 small" style="border-top: 1px solid rgba(255, 255, 255, 0.1); color: rgba(255, 255, 255, 0.6);">
            <div>&copy; {{ date('Y') }} SimulasiCPNS.</div>
            <div>Latihan CAT SKD Mandiri</div>
        </div>
    </div>
</footer>
@endsection
