@extends('layouts.guest')

@section('title', 'Materi SKD — TWK, TIU, TKP & Kedinasan')
@section('meta_description', 'Materi belajar SKD CPNS dan sekolah kedinasan lengkap: TWK, TIU, TKP, kedinasan, dan materi pendukung, lengkap dengan poin penting dan contoh soal pembahasan.')

@push('meta')
    <link rel="canonical" href="{{ route('materi.index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Materi SKD CATCPNS — TWK, TIU, TKP & Kedinasan">
    <meta property="og:description" content="Belajar materi SKD per bab dengan poin penting, contoh soal, dan pembahasan. Gratis, tanpa login.">
    <meta property="og:url" content="{{ route('materi.index') }}">
    <meta name="twitter:card" content="summary">
@endpush

@section('content')
@include('articles.partials.header')

<section class="gz-hero gz-hero-clean py-5">
    <div class="container-xl py-3">
        <span class="gz-chip mb-3"><i class="ti ti-books me-1"></i> Materi Belajar</span>
        <h1 class="display-6 fw-bold text-white mb-2">Materi SKD, <span class="gz-grad-text">per bab, siap dipelajari</span></h1>
        <p class="fs-4 mb-0" style="color:rgba(255,255,255,.78)">
            Pahami dulu materinya, baru gas latihan soal. Setiap bab dilengkapi poin penting, contoh soal, dan pembahasan.
        </p>
    </div>
</section>

<div class="container-xl py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('landing') }}">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Materi</li>
        </ol>
    </nav>

    <div class="row g-3 g-lg-4">
        @foreach ($categories as $cat)
            <div class="col-md-6 col-lg-4">
                <article class="card h-100 apple-card-hover overflow-hidden">
                    <div class="card-body d-flex flex-column p-4">
                        <span class="avatar avatar-lg mb-3 text-white" style="background:{{ $cat['warna'] }};border-radius:16px">
                            <i class="ti {{ $cat['ikon'] }}" style="font-size:1.6rem"></i>
                        </span>
                        <h2 class="h3 mb-2">{{ $cat['judul'] }}</h2>
                        <p class="text-secondary flex-grow-1">{{ $cat['deskripsi'] }}</p>
                        <div class="d-flex align-items-center justify-content-between mt-2">
                            <span class="badge gz-section-badge">{{ $cat['jumlah_bab'] }} bab</span>
                            <a href="{{ route('materi.'.$cat['slug']) }}" class="btn btn-primary btn-pill btn-sm">
                                Mulai Belajar <i class="ti ti-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </article>
            </div>
        @endforeach

        <div class="col-md-6 col-lg-4">
            <article class="card h-100 gz-dark overflow-hidden">
                <div class="card-body d-flex flex-column p-4">
                    <span class="gz-chip mb-3 align-self-start"><i class="ti ti-target-arrow me-1"></i> Sudah paham materi?</span>
                    <h2 class="h3 text-white mb-2">Uji dengan tryout 110 soal</h2>
                    <p class="flex-grow-1" style="color:rgba(255,255,255,.78)">
                        Simulasi CAT gabungan TWK, TIU, dan TKP lengkap dengan timer, pembahasan, dan peringkat.
                    </p>
                    @auth
                        <a href="{{ route('packages.index', ['category' => 'SKD']) }}" class="btn gz-cta btn-pill align-self-start">
                            Mulai Tryout <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn gz-cta btn-pill align-self-start">
                            Daftar Gratis <i class="ti ti-arrow-right ms-1"></i>
                        </a>
                    @endauth
                </div>
            </article>
        </div>
    </div>
</div>

<footer class="gz-footer py-4 mt-4">
    <div class="container-xl d-flex flex-wrap justify-content-between gap-2 small" style="color:rgba(255,255,255,.72)">
        <span>&copy; {{ date('Y') }} CATCPNS — PT. Mikayla Indo Teknologi</span>
        <span>Bukan situs resmi BKN/KemenPANRB. Info resmi: <a href="https://sscasn.bkn.go.id" target="_blank" rel="noopener" style="color:#2dd4bf">sscasn.bkn.go.id</a></span>
    </div>
</footer>
@endsection
