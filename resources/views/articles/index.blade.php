@extends('layouts.guest')

@section('title', ($category->name ?? 'Artikel').' — Bacaan Seru Pejuang ASN')
@section('meta_description', $category->description ?? 'Artikel info CPNS, tips SKD, karier ASN, beasiswa, teknologi, motivasi, dan peluang kerja dari CATCPNS.')

@push('meta')
    <link rel="canonical" href="{{ $category ? route('articles.category', $category->slug) : route('articles.index') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $category->name ?? 'Artikel CATCPNS' }}">
    <meta property="og:description" content="{{ $category->description ?? 'Bacaan seru untuk pejuang ASN: info, tips, karier, dan motivasi.' }}">
    <meta property="og:url" content="{{ url()->current() }}">
@endpush

@section('content')
@include('articles.partials.header')

<section class="gz-hero py-5">
    <div class="container-xl py-3">
        <span class="gz-chip mb-3"><i class="ti ti-news me-1"></i> Artikel CATCPNS</span>
        <h1 class="display-6 fw-bold text-white mb-2">
            {{ $category->name ?? 'Bacaan seru buat pejuang ASN' }}
        </h1>
        <p class="fs-4 mb-0" style="color:rgba(255,255,255,.78)">
            {{ $category->description ?? 'Bukan cuma simulasi: info seleksi, tips belajar, karier ASN, beasiswa, teknologi, sampai kisah penyemangat.' }}
        </p>
    </div>
</section>

<div class="container-xl py-4">
    {{-- Tab kategori horizontal --}}
    <div class="d-flex gap-2 overflow-auto pb-2 mb-4" style="scrollbar-width:thin">
        <a href="{{ route('articles.index') }}"
           class="btn btn-sm btn-pill flex-shrink-0 {{ ! $category ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('articles.category', $cat->slug) }}"
               class="btn btn-sm btn-pill flex-shrink-0 {{ $category?->id === $cat->id ? 'btn-primary' : 'btn-outline-primary' }}">
                <i class="ti {{ $cat->icon ?: 'ti-tag' }} me-1"></i>{{ $cat->name }}
                <span class="badge bg-white text-dark ms-1">{{ $cat->published_count }}</span>
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            @if ($q !== '')
                <div class="alert alert-info d-flex justify-content-between align-items-center">
                    <span>Hasil pencarian: <strong>{{ $q }}</strong> ({{ $articles->total() }} artikel)</span>
                    <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-primary">Reset</a>
                </div>
            @endif

            @if ($featured && $q === '' && $articles->currentPage() === 1)
                @php $color = $featured->category->color ?: '#7c3aed'; @endphp
                <article class="card overflow-hidden mb-4 apple-card-hover">
                    <div class="row g-0">
                        <div class="col-md-6">
                            <a href="{{ route('articles.show', $featured->slug) }}">
                                @if ($featured->coverUrl())
                                    <img src="{{ $featured->coverUrl() }}" alt="{{ $featured->title }}" class="w-100 h-100" style="object-fit:cover;min-height:260px">
                                @else
                                    <div class="d-flex align-items-center justify-content-center text-white h-100" style="min-height:260px;background:linear-gradient(135deg,{{ $color }},#10101c)">
                                        <i class="ti {{ $featured->category->icon ?: 'ti-star' }}" style="font-size:4rem"></i>
                                    </div>
                                @endif
                            </a>
                        </div>
                        <div class="col-md-6">
                            <div class="card-body p-4 d-flex flex-column h-100">
                                <div class="d-flex gap-2 mb-2">
                                    <span class="badge text-white" style="background:{{ $color }}">{{ $featured->category->name }}</span>
                                    <span class="badge bg-yellow-lt text-yellow"><i class="ti ti-star me-1"></i>Unggulan</span>
                                </div>
                                <h2 class="h2">
                                    <a href="{{ route('articles.show', $featured->slug) }}" class="text-dark text-decoration-none">{{ $featured->title }}</a>
                                </h2>
                                <p class="text-secondary flex-grow-1">{{ $featured->excerpt }}</p>
                                <div class="small text-secondary mb-3">
                                    {{ $featured->author->name ?? 'Tim CATCPNS' }} ·
                                    {{ optional($featured->published_at)->translatedFormat('d M Y') }} ·
                                    {{ $featured->readingMinutes() }} menit baca
                                </div>
                                <a href="{{ route('articles.show', $featured->slug) }}" class="btn btn-primary btn-pill align-self-start">
                                    Baca Artikel <i class="ti ti-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            @endif

            @if ($articles->isEmpty())
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="ti ti-news-off fs-1 text-secondary"></i>
                        <h2 class="h3 mt-2">Belum ada artikel</h2>
                        <p class="text-secondary">Coba kata kunci atau kategori lain, ya.</p>
                        <a href="{{ route('articles.index') }}" class="btn btn-primary btn-pill">Lihat Semua Artikel</a>
                    </div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($articles as $article)
                        <div class="col-md-6">
                            @include('articles.partials.card', ['article' => $article])
                        </div>
                        @if ($loop->iteration === 4)
                            <div class="col-12">
                                @include('partials.adsense-slot', ['placement' => 'article'])
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="mt-4">{{ $articles->links() }}</div>
            @endif

            @if ($popular->isNotEmpty())
                <h2 class="h3 mt-5 mb-3"><i class="ti ti-flame text-danger me-1"></i> Paling Banyak Dibaca</h2>
                <div class="card">
                    <div class="list-group list-group-flush">
                        @foreach ($popular as $i => $item)
                            <a href="{{ route('articles.show', $item->slug) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3">
                                <span class="avatar bg-primary-lt text-primary fw-bold">{{ $i + 1 }}</span>
                                <span class="flex-grow-1">
                                    <span class="d-block fw-semibold">{{ $item->title }}</span>
                                    <span class="small text-secondary">{{ $item->category->name }} · {{ number_format($item->views, 0, ',', '.') }} kali dibaca</span>
                                </span>
                                <i class="ti ti-chevron-right text-secondary"></i>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <aside class="col-lg-4">
            @include('articles.partials.sidebar')
        </aside>
    </div>
</div>

<footer class="gz-footer py-4 mt-4">
    <div class="container-xl d-flex flex-wrap justify-content-between gap-2 small" style="color:rgba(255,255,255,.72)">
        <span>&copy; {{ date('Y') }} CATCPNS — PT. Mikayla Indo Teknologi</span>
        <span>Bukan situs resmi BKN/KemenPANRB. Info resmi: <a href="https://sscasn.bkn.go.id" target="_blank" rel="noopener" style="color:#2dd4bf">sscasn.bkn.go.id</a></span>
    </div>
</footer>
@endsection
