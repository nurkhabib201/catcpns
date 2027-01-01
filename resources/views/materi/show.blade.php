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
    .gz-materi-body{font-size:1.02rem;line-height:1.8;color:#26263a;text-align:justify;text-justify:inter-word}
    .gz-materi-body p,.gz-materi-body li{margin-bottom:1rem;text-align:justify}
    .gz-toc-link{display:flex;gap:.6rem;align-items:flex-start;padding:.55rem .7rem;border-radius:12px;color:#26263a;text-decoration:none;font-weight:600;font-size:.92rem}
    .gz-toc-link:hover{background:rgba(124,58,237,.08);color:var(--gz-violet)}
    .gz-toc-num{flex:0 0 auto;width:1.55rem;height:1.55rem;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;background:var(--gz-grad-soft);color:var(--gz-violet);font-size:.8rem;font-weight:800}
    .gz-contoh{background:rgba(124,58,237,.05);border:1.5px solid rgba(124,58,237,.16);border-radius:16px;padding:1.1rem 1.2rem}
    .gz-contoh ol{margin-bottom:.6rem}
    .gz-contoh summary{cursor:pointer;font-weight:800;color:var(--gz-violet)}
    .gz-materi-fig{margin:1.2rem 0;text-align:center}
    .gz-materi-fig img{max-width:100%;height:auto;border-radius:16px;border:1.5px solid rgba(124,58,237,.18);background:#fffdf5}
    .gz-materi-fig figcaption{margin-top:.5rem;font-size:.88rem;color:#6b6b82}
    .gz-materi-table{overflow-x:auto;-webkit-overflow-scrolling:touch;margin:1rem 0;border-radius:14px;border:1.5px solid rgba(124,58,237,.16)}
    .gz-materi-table table{width:100%;border-collapse:collapse;font-size:.94rem;min-width:480px}
    .gz-materi-table th{background:rgba(124,58,237,.1);text-align:left;padding:.65rem .8rem;color:#26263a}
    .gz-materi-table td{padding:.6rem .8rem;border-top:1px solid rgba(38,38,58,.08);vertical-align:top}
    .gz-subbab{margin-top:1.4rem}
    .gz-bab-toggle{cursor:pointer;list-style:none}
    .gz-bab-toggle::-webkit-details-marker{display:none}
    .gz-bab-toggle .gz-bab-chev{transition:transform .2s}
    details[open]>.gz-bab-toggle .gz-bab-chev{transform:rotate(180deg)}
    .gz-toc-card{max-height:calc(100dvh - 112px);overflow-y:auto;overscroll-behavior:contain}
    .gz-toc-mobilebar{position:sticky;top:84px;z-index:1019;margin-bottom:1rem}
    .gz-toc-open{display:flex;align-items:center;gap:.6rem;width:100%;min-height:52px;padding:.7rem 1rem;border:0;border-radius:16px;background:var(--gz-grad);color:#fff;font-weight:800;font-size:1rem;box-shadow:0 14px 32px rgba(124,58,237,.35);cursor:pointer}
    .gz-toc-open .gz-toc-count{margin-left:auto;background:rgba(255,255,255,.22);border-radius:999px;padding:.15rem .65rem;font-size:.82rem;font-weight:700}
    .gz-toc-backdrop{position:fixed;inset:0;z-index:1055;background:rgba(16,16,28,.55);backdrop-filter:blur(4px);-webkit-backdrop-filter:blur(4px);opacity:0;pointer-events:none;transition:opacity .25s}
    .gz-toc-sheet{position:fixed;left:0;right:0;bottom:0;z-index:1060;background:#fff;border-radius:24px 24px 0 0;box-shadow:0 -18px 50px rgba(16,16,28,.35);max-height:min(82dvh,720px);display:flex;flex-direction:column;transform:translateY(105%);transition:transform .3s ease;visibility:hidden}
    .gz-toc-sheet.open{transform:translateY(0);visibility:visible}
    .gz-toc-backdrop.open{opacity:1;pointer-events:auto}
    .gz-toc-sheet-head{display:flex;align-items:center;gap:.6rem;padding:1rem 1.1rem .7rem;border-bottom:1px solid rgba(38,38,58,.08)}
    .gz-toc-sheet-head h2{margin:0;font-size:1.1rem;font-weight:800}
    .gz-toc-close{margin-left:auto;width:42px;height:42px;border:0;border-radius:12px;background:rgba(124,58,237,.1);color:var(--gz-violet);font-size:1.25rem;display:inline-flex;align-items:center;justify-content:center;cursor:pointer}
    .gz-toc-sheet nav{overflow-y:auto;overscroll-behavior:contain;padding:.7rem .8rem calc(1rem + env(safe-area-inset-bottom))}
    .gz-toc-sheet .gz-toc-link{min-height:48px;align-items:center}
    body.gz-toc-locked{overflow:hidden}
    @media (max-width:991.98px){html{scroll-padding-top:152px}}
    @media (max-width:767.98px){.gz-materi-body{font-size:1rem;line-height:1.75}.gz-materi-table table{min-width:420px}}
    @media (prefers-reduced-motion:reduce){.gz-toc-sheet,.gz-toc-backdrop,.gz-bab-toggle .gz-bab-chev{transition:none}}
</style>
@endpush

@push('scripts')
<script>
(function () {
    var babs = Array.prototype.slice.call(document.querySelectorAll('details.gz-bab'));
    var initialized = false;
    var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    function scrollToBab(d) {
        var card = d.closest('article') || d;
        requestAnimationFrame(function () {
            var offset = window.innerWidth < 992 ? 148 : 84;
            var y = card.getBoundingClientRect().top + window.pageYOffset - offset;
            window.scrollTo({ top: Math.max(0, y), behavior: reduceMotion ? 'auto' : 'smooth' });
        });
    }
    function openOnly(targetDetail) {
        babs.forEach(function (d) {
            if (d !== targetDetail && d.open) d.open = false;
        });
    }
    babs.forEach(function (d, i) {
        if (i !== 0 && d.open) d.open = false;
        d.addEventListener('toggle', function () {
            if (!initialized || !d.open) return;
            openOnly(d);
            scrollToBab(d);
        });
    });
    var openBtn = document.getElementById('gz-toc-open');
    var sheet = document.getElementById('gz-toc-sheet');
    var backdrop = document.getElementById('gz-toc-backdrop');
    var closeBtn = document.getElementById('gz-toc-close');
    function openSheet() {
        if (!sheet) return;
        sheet.classList.add('open');
        backdrop.classList.add('open');
        sheet.removeAttribute('aria-hidden');
        openBtn.setAttribute('aria-expanded', 'true');
        document.body.classList.add('gz-toc-locked');
        if (closeBtn) closeBtn.focus();
    }
    function closeSheet(returnFocus) {
        if (!sheet || !sheet.classList.contains('open')) return;
        sheet.classList.remove('open');
        backdrop.classList.remove('open');
        sheet.setAttribute('aria-hidden', 'true');
        openBtn.setAttribute('aria-expanded', 'false');
        document.body.classList.remove('gz-toc-locked');
        if (returnFocus && openBtn) openBtn.focus();
    }
    if (openBtn) openBtn.addEventListener('click', openSheet);
    if (closeBtn) closeBtn.addEventListener('click', function () { closeSheet(true); });
    if (backdrop) backdrop.addEventListener('click', function () { closeSheet(true); });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeSheet(true);
    });
    document.querySelectorAll('.gz-toc-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            var target = document.querySelector(link.getAttribute('href'));
            if (!target) return;
            e.preventDefault();
            var d = target.querySelector('details.gz-bab');
            if (d) { openOnly(d); d.open = true; }
            closeSheet(false);
            history.replaceState(null, '', link.getAttribute('href'));
            scrollToBab(d || target);
        });
    });
    initialized = true;
})();
</script>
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

<section class="gz-hero gz-hero-clean py-5">
    <div class="container-xl py-3">
        <span class="gz-chip mb-3"><i class="ti {{ $materi['ikon'] }} me-1"></i> Materi {{ $materi['singkat'] }} · {{ count($materi['bab']) }} bab</span>
        <h1 class="display-6 fw-bold text-white mb-2">{{ $materi['judul'] }}</h1>
        <p class="fs-4 mb-0" style="color:rgba(255,255,255,.78); max-width: 760px;">{{ $materi['deskripsi'] }}</p>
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

    {{-- Tombol daftar isi HP: sticky di bawah header, membuka bottom sheet --}}
    <div class="gz-toc-mobilebar d-lg-none">
        <button type="button" id="gz-toc-open" class="gz-toc-open" aria-expanded="false" aria-controls="gz-toc-sheet" aria-label="Buka daftar isi {{ $materi['judul'] }}">
            <i class="ti ti-list" aria-hidden="true"></i> Daftar Isi
            <span class="gz-toc-count">{{ count($materi['bab']) }} bab</span>
        </button>
    </div>

    <div class="row g-4">
        {{-- Daftar isi desktop: sticky di samping, terlihat penuh --}}
        <aside class="col-lg-4 col-xl-3 d-none d-lg-block">
            <div class="card sticky-lg-top gz-toc-card" style="top:80px">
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
                </div>
            </div>
        </aside>

        {{-- Isi bab --}}
        <div class="col-lg-8 col-xl-9">
            @foreach ($materi['bab'] as $i => $bab)
                <article id="{{ $bab['slug'] }}" class="card mb-4">
                    <details class="gz-bab" @if ($i === 0) open @endif>
                        <summary class="gz-bab-toggle card-body p-4 p-md-5 pb-0 pb-md-0">
                            <span class="badge gz-section-badge mb-2">Bab {{ $i + 1 }}</span>
                            <h2 class="h2 mb-1 d-flex justify-content-between align-items-start gap-3">
                                <span>{{ $bab['judul'] }}</span>
                                <i class="ti ti-chevron-down gz-bab-chev flex-shrink-0" aria-hidden="true"></i>
                            </h2>
                            <span class="small text-secondary">Ketuk untuk membuka / menutup bab</span>
                        </summary>
                        <div class="card-body p-4 p-md-5 pt-3 pt-md-3">
                            <div class="gz-materi-body">
                                @foreach ($bab['isi'] ?? [] as $paragraf)
                                    <p>{{ $paragraf }}</p>
                                @endforeach
                            </div>

                            @foreach ($bab['gambar'] ?? [] as $gambar)
                                <figure class="gz-materi-fig">
                                    <img src="{{ asset($gambar['src']) }}" alt="{{ $gambar['alt'] ?? $bab['judul'] }}" loading="lazy">
                                    @if (! empty($gambar['caption']))
                                        <figcaption>{{ $gambar['caption'] }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach

                            @foreach ($bab['subbab'] ?? [] as $subbab)
                                <section class="gz-subbab">
                                    <h3 class="h3 mb-2">{{ $subbab['judul'] }}</h3>
                                    <div class="gz-materi-body">
                                        @foreach ($subbab['isi'] ?? [] as $paragraf)
                                            <p>{{ $paragraf }}</p>
                                        @endforeach
                                    </div>
                                </section>
                            @endforeach

                            @foreach ($bab['tabel'] ?? [] as $tabel)
                                <div class="mt-4">
                                    @if (! empty($tabel['judul']))
                                        <h3 class="h4 mb-2">{{ $tabel['judul'] }}</h3>
                                    @endif
                                    <div class="gz-materi-table">
                                        <table>
                                            <thead>
                                                <tr>
                                                    @foreach ($tabel['kolom'] ?? [] as $kolom)
                                                        <th>{{ $kolom }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($tabel['baris'] ?? [] as $baris)
                                                    <tr>
                                                        @foreach ($baris as $sel)
                                                            <td>{{ $sel }}</td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endforeach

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

                            @if (! empty($bab['jebakan']))
                                <div class="alert alert-warning mt-3 mb-0">
                                    <div class="fw-bold mb-2"><i class="ti ti-alert-triangle me-1"></i> Jebakan Ujian</div>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($bab['jebakan'] as $jebakan)
                                            <li>{{ $jebakan }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @php
                                $daftarContoh = $bab['contoh_soal_list'] ?? (! empty($bab['contoh_soal']) ? [$bab['contoh_soal']] : []);
                            @endphp
                            @foreach ($daftarContoh as $noContoh => $contoh)
                                <div class="gz-contoh mt-4">
                                    <div class="fw-bold mb-2"><i class="ti ti-help-circle me-1 text-primary"></i> Contoh Soal {{ $noContoh + 1 }}</div>
                                    @if (! empty($contoh['gambar']))
                                        <figure class="gz-materi-fig">
                                            <img src="{{ asset($contoh['gambar']) }}" alt="Gambar contoh soal {{ $bab['judul'] }}" loading="lazy">
                                        </figure>
                                    @endif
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
                            @endforeach

                            @if (! empty($bab['tips']))
                                <p class="mt-4 mb-0"><span class="badge bg-yellow-lt text-yellow me-2"><i class="ti ti-bulb me-1"></i>Tips</span>{{ $bab['tips'] }}</p>
                            @endif
                        </div>
                    </details>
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

{{-- Bottom sheet daftar isi HP --}}
<div id="gz-toc-backdrop" class="gz-toc-backdrop d-lg-none" aria-hidden="true"></div>
<div id="gz-toc-sheet" class="gz-toc-sheet d-lg-none" role="dialog" aria-modal="true" aria-labelledby="gz-toc-sheet-title" aria-hidden="true">
    <div class="gz-toc-sheet-head">
        <i class="ti ti-list text-primary" aria-hidden="true"></i>
        <h2 id="gz-toc-sheet-title">Daftar Isi {{ $materi['singkat'] }}</h2>
        <button type="button" id="gz-toc-close" class="gz-toc-close" aria-label="Tutup daftar isi">
            <i class="ti ti-x" aria-hidden="true"></i>
        </button>
    </div>
    <nav aria-label="Daftar isi {{ $materi['judul'] }}">
        @foreach ($materi['bab'] as $i => $bab)
            <a class="gz-toc-link" href="#{{ $bab['slug'] }}">
                <span class="gz-toc-num">{{ $i + 1 }}</span>
                <span>{{ $bab['judul'] }}</span>
            </a>
        @endforeach
    </nav>
</div>

<footer class="gz-footer py-4 mt-4">
    <div class="container-xl d-flex flex-wrap justify-content-between gap-2 small" style="color:rgba(255,255,255,.72)">
        <span>&copy; {{ date('Y') }} CATCPNS — PT. Mikayla Indo Teknologi</span>
        <span>Bukan situs resmi BKN/KemenPANRB. Info resmi: <a href="https://sscasn.bkn.go.id" target="_blank" rel="noopener" style="color:#2dd4bf">sscasn.bkn.go.id</a></span>
    </div>
</footer>
@endsection
