@extends('layouts.guest')

@section('title', $materi['judul'].' — Materi SKD Lengkap')
@section('meta_description', $materi['meta_description'])

@push('meta')
    <link rel="canonical" href="{{ route('materi.'.$materi['slug']) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $materi['judul'] }} — Materi SKD Lengkap">
    <meta property="og:description" content="{{ $materi['meta_description'] }}">
    <meta property="og:url" content="{{ route('materi.'.$materi['slug']) }}">
    <meta name="twitter:card" content="summary">
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('landing')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Materi', 'item' => route('materi.index')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $materi['judul'], 'item' => route('materi.'.$materi['slug'])],
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@push('styles')
<style>
    html{scroll-padding-top:96px}
    .gz-materi-body{font-size:1.02rem;line-height:1.8;color:#26263a}
    .gz-materi-body p{margin-bottom:1rem}
    .gz-toc-link{display:flex;gap:.6rem;align-items:flex-start;padding:.55rem .7rem;border-radius:12px;color:#26263a;text-decoration:none;font-weight:600;font-size:.92rem}
    .gz-toc-link:hover{background:rgba(124,58,237,.08);color:var(--gz-violet)}
    .gz-toc-num{flex:0 0 auto;width:1.55rem;height:1.55rem;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;background:var(--gz-grad-soft);color:var(--gz-violet);font-size:.8rem;font-weight:800}
    .gz-contoh{background:rgba(124,58,237,.05);border:1.5px solid rgba(124,58,237,.16);border-radius:16px;padding:1.1rem 1.2rem}
    .gz-contoh ol{margin-bottom:.6rem}
    .gz-contoh summary{cursor:pointer;font-weight:800;color:var(--gz-violet)}
    @media (max-width:767.98px){.gz-materi-body{font-size:1rem;line-height:1.75}}
</style>
@endpush

@section('content')
@include('articles.partials.header')

@php
    $paketKategori = match ($materi['slug']) {
        'twk' => 'TWK',
        'tiu' => 'TIU',
        'tkp' => 'TKP',
        'kedinasan' => 'SKD',
        default => null,
    };
@endphp

<section class="gz-hero py-5">
    <div class="container-xl py-3">
        <span class="gz-chip mb-3"><i class="ti {{ $materi['ikon'] }} me-1"></i> Materi {{ $materi['singkat'] }} · {{ count($materi['bab']) }} bab</span>
        <h1 class="display-6 fw-bold text-white mb-2">{{ $materi['judul'] }}</h1>
        <p class="fs-4 mb-0" style="color:rgba(255,255,255,.78)">{{ $materi['deskripsi'] }}</p>
    </div>
</section>

<div class="container-xl py-4">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="{{ route('landing') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('materi.index') }}">Materi</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $materi['judul'] }}</li>
        </ol>
    </nav>

    {{-- Tab kategori materi --}}
    <div class="d-flex gap-2 overflow-auto pb-2 mb-4" style="scrollbar-width:thin">
        @foreach ($categories as $cat)
            <a href="{{ route('materi.'.$cat['slug']) }}"
               class="btn btn-sm btn-pill flex-shrink-0 {{ $cat['slug'] === $materi['slug'] ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="ti {{ $cat['ikon'] }} me-1"></i>{{ $cat['judul'] }}
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Daftar isi --}}
        <aside class="col-lg-4 col-xl-3">
            <div class="card sticky-lg-top" style="top:96px">
                <div class="card-body p-3">
                    <h2 class="h4 mb-2 px-1"><i class="ti ti-list me-1 text-primary"></i> Daftar Isi</h2>
                    <nav aria-label="Daftar isi {{ $materi['judul'] }}">
                        @foreach ($materi['bab'] as $i => $bab)
                            <a class="gz-toc-link" href="#{{ $bab['slug'] }}">
                                <span class="gz-toc-num">{{ $i + 1 }}</span>
                                <span>{{ $bab['judul'] }}</span>
                            </a>
                        @endforeach
                    </nav>
                    <div class="border-top mt-3 pt-3 px-1">
                        @if ($paketKategori)
                            @auth
                                <a href="{{ route('packages.index', ['category' => $paketKategori]) }}" class="btn btn-primary btn-pill w-100">
                                    <i class="ti ti-target-arrow me-1"></i>
                                    {{ $materi['slug'] === 'kedinasan' ? 'Tryout Kedinasan (110 Soal)' : 'Latihan Soal '.$materi['singkat'] }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-pill w-100">
                                    <i class="ti ti-login me-1"></i>
                                    {{ $materi['slug'] === 'kedinasan' ? 'Masuk untuk Tryout Kedinasan' : 'Masuk untuk Latihan '.$materi['singkat'] }}
                                </a>
                                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-pill w-100 mt-2">Daftar Gratis</a>
                            @endauth
                        @else
                            <a href="{{ route('articles.index') }}" class="btn btn-primary btn-pill w-100">
                                <i class="ti ti-news me-1"></i> Baca Artikel
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </aside>

        {{-- Isi bab --}}
        <div class="col-lg-8 col-xl-9">
            @foreach ($materi['bab'] as $i => $bab)
                <article id="{{ $bab['slug'] }}" class="card mb-4">
                    <div class="card-body p-4 p-md-5">
                        <span class="badge gz-section-badge mb-2">Bab {{ $i + 1 }}</span>
                        <h2 class="h2 mb-3">{{ $bab['judul'] }}</h2>

                        <div class="gz-materi-body">
                            @foreach ($bab['isi'] as $paragraf)
                                <p>{{ $paragraf }}</p>
                            @endforeach
                        </div>

                        @if (! empty($bab['poin_penting']))
                            <div class="alert alert-info mt-3 mb-0">
                                <div class="fw-bold mb-2"><i class="ti ti-pin me-1"></i> Poin Penting</div>
                                <ul class="mb-0 ps-3">
                                    @foreach ($bab['poin_penting'] as $poin)
                                        <li>{{ $poin }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (! empty($bab['contoh_soal']))
                            @php $contoh = $bab['contoh_soal']; @endphp
                            <div class="gz-contoh mt-4">
                                <div class="fw-bold mb-2"><i class="ti ti-help-circle me-1 text-primary"></i> Contoh Soal</div>
                                <p class="mb-2">{{ $contoh['soal'] }}</p>
                                <ol type="A" class="ps-4">
                                    @foreach ($contoh['opsi'] as $opsi)
                                        <li>{{ $opsi }}</li>
                                    @endforeach
                                </ol>
                                <details>
                                    <summary>Lihat kunci &amp; pembahasan</summary>
                                    <p class="mt-2 mb-1"><strong>Kunci: {{ $contoh['kunci'] }}</strong></p>
                                    <p class="mb-0 text-secondary">{{ $contoh['pembahasan'] }}</p>
                                </details>
                            </div>
                        @endif

                        @if (! empty($bab['tips']))
                            <p class="mt-4 mb-0"><span class="badge bg-yellow-lt text-yellow me-2"><i class="ti ti-bulb me-1"></i>Tips</span>{{ $bab['tips'] }}</p>
                        @endif
                    </div>
                </article>

                @if ($loop->iteration === 3)
                    <div class="mb-4">
                        @include('partials.adsense-slot', ['placement' => 'article'])
                    </div>
                @endif
            @endforeach

            {{-- CTA akhir --}}
            <section class="card gz-dark overflow-hidden">
                <div class="card-body p-4 p-md-5 text-center">
                    <h2 class="h2 text-white mb-2">Sudah baca semua bab?</h2>
                    <p class="mb-4" style="color:rgba(255,255,255,.78)">
                        Materi tanpa latihan cepat lupa. Uji pemahamanmu sekarang dengan paket soal ber-timer dan pembahasan.
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-2">
                        @if ($paketKategori)
                            @auth
                                <a href="{{ route('packages.index', ['category' => $paketKategori]) }}" class="btn gz-cta btn-pill px-4">
                                    <i class="ti ti-target-arrow me-1"></i>
                                    {{ $materi['slug'] === 'kedinasan' ? 'Mulai Tryout Kedinasan' : 'Latihan Soal '.$materi['singkat'] }}
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="btn gz-cta btn-pill px-4">Daftar Gratis &amp; Latihan</a>
                                <a href="{{ route('login') }}" class="btn gz-ghost btn-pill px-4">Sudah Punya Akun? Masuk</a>
                            @endauth
                        @else
                            <a href="{{ route('articles.index') }}" class="btn gz-cta btn-pill px-4">
                                <i class="ti ti-news me-1"></i> Baca Artikel CATCPNS
                            </a>
                            <a href="{{ route('materi.index') }}" class="btn gz-ghost btn-pill px-4">Lihat Semua Materi</a>
                        @endif
                    </div>
                </div>
            </section>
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
