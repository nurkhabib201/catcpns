@extends('layouts.guest')

@section('title', $article->meta_title ?: $article->title)
@section('meta_description', $article->meta_description ?: $article->excerpt)

@push('meta')
    <link rel="canonical" href="{{ route('articles.show', $article->slug) }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $article->meta_title ?: $article->title }}">
    <meta property="og:description" content="{{ $article->meta_description ?: $article->excerpt }}">
    <meta property="og:url" content="{{ route('articles.show', $article->slug) }}">
    @if ($article->coverUrl())
        <meta property="og:image" content="{{ $article->coverUrl() }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json">
    {!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => $article->title,
        'description' => $article->meta_description ?: $article->excerpt,
        'datePublished' => optional($article->published_at)->toAtomString(),
        'dateModified' => optional($article->updated_at)->toAtomString(),
        'author' => ['@type' => 'Person', 'name' => $article->author->name ?? 'Tim CATCPNS'],
        'publisher' => ['@type' => 'Organization', 'name' => 'CATCPNS'],
        'mainEntityOfPage' => route('articles.show', $article->slug),
        'image' => $article->coverUrl(),
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@push('styles')
<style>
    .article-body{font-size:1.05rem;line-height:1.85;color:#26263a}
    .article-body h2{font-size:1.45rem;margin:1.8rem 0 .7rem}
    .article-body p{margin-bottom:1.1rem}
    .article-body ul{margin-bottom:1.1rem;padding-left:1.3rem}
    .article-body li{margin-bottom:.4rem}
</style>
@endpush

@section('content')
@include('articles.partials.header')

<div class="container-xl py-4">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('landing') }}">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('articles.category', $article->category->slug) }}">{{ $article->category->name }}</a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($article->title, 40) }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="card overflow-hidden">
                @if ($article->coverUrl())
                    <img src="{{ $article->coverUrl() }}" alt="{{ $article->title }}" class="card-img-top" style="max-height:420px;object-fit:cover">
                @else
                    <div class="d-flex align-items-center justify-content-center text-white" style="height:220px;background:linear-gradient(135deg,{{ $article->category->color ?: '#7c3aed' }},#10101c)">
                        <i class="ti {{ $article->category->icon ?: 'ti-news' }}" style="font-size:4rem"></i>
                    </div>
                @endif
                <div class="card-body p-4 p-md-5">
                    <a href="{{ route('articles.category', $article->category->slug) }}"
                       class="badge text-white text-decoration-none mb-3" style="background:{{ $article->category->color ?: '#7c3aed' }}">
                        {{ $article->category->name }}
                    </a>
                    <h1 class="display-6 fw-bold mb-3">{{ $article->title }}</h1>
                    @if ($article->excerpt)
                        <p class="fs-4 text-secondary">{{ $article->excerpt }}</p>
                    @endif
                    <div class="d-flex flex-wrap gap-3 small text-secondary border-top border-bottom py-3 mb-4">
                        <span><i class="ti ti-user me-1"></i>{{ $article->author->name ?? 'Tim CATCPNS' }}</span>
                        <span><i class="ti ti-calendar me-1"></i>{{ optional($article->published_at)->translatedFormat('d F Y') }}</span>
                        <span><i class="ti ti-clock me-1"></i>{{ $article->readingMinutes() }} menit baca</span>
                        <span><i class="ti ti-eye me-1"></i>{{ number_format($article->views, 0, ',', '.') }} kali dibaca</span>
                    </div>

                    <div class="article-body">
                        @php
                            $bodyParts = explode('</p>', $article->renderedBody());
                        @endphp
                        @foreach ($bodyParts as $i => $part)
                            {!! $part !!}@if ($i < count($bodyParts) - 1)</p>@endif
                            @if ($i === 2)
                                @include('partials.adsense-slot', ['placement' => 'article'])
                            @endif
                        @endforeach
                    </div>

                    @php
                        $shareUrl = route('articles.show', $article->slug);
                        $shareText = $article->title;
                    @endphp
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-5 pt-4 border-top">
                        <span class="fw-bold me-1">Bagikan:</span>
                        <a class="btn btn-sm btn-success btn-pill" target="_blank" rel="noopener"
                           href="https://wa.me/?text={{ urlencode($shareText.' '.$shareUrl) }}">
                            <i class="ti ti-brand-whatsapp me-1"></i>WhatsApp
                        </a>
                        <a class="btn btn-sm btn-info btn-pill text-white" target="_blank" rel="noopener"
                           href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}">
                            <i class="ti ti-brand-telegram me-1"></i>Telegram
                        </a>
                        <a class="btn btn-sm btn-dark btn-pill" target="_blank" rel="noopener"
                           href="https://twitter.com/intent/tweet?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareText) }}">
                            <i class="ti ti-brand-x me-1"></i>X
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-primary btn-pill" id="copy-link-btn">
                            <i class="ti ti-link me-1"></i><span>Salin Tautan</span>
                        </button>
                    </div>
                </div>
            </article>

            <div class="card gz-dark border-0 mt-4">
                <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div>
                        <h2 class="h3 text-white mb-1">Habis baca, langsung latihan yuk!</h2>
                        <p class="mb-0 small" style="color:rgba(255,255,255,.75)">Paket TWK, TIU, TKP gratis dengan timer CAT dan pembahasan.</p>
                    </div>
                    <a href="{{ auth()->check() ? route('packages.index') : route('register') }}" class="btn gz-cta btn-pill px-4">
                        Mulai Latihan <i class="ti ti-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            @include('partials.adsense-slot', ['placement' => 'article'])

            @if ($related->isNotEmpty())
                <h2 class="h3 mt-5 mb-3">Artikel Terkait</h2>
                <div class="row g-3">
                    @foreach ($related as $item)
                        <div class="col-md-4">
                            @include('articles.partials.card', ['article' => $item])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside class="col-lg-4">
            @include('articles.partials.sidebar', ['q' => ''])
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

@push('scripts')
<script>
    document.getElementById('copy-link-btn')?.addEventListener('click', async function () {
        const label = this.querySelector('span');
        try {
            await navigator.clipboard.writeText(@json(route('articles.show', $article->slug)));
            label.textContent = 'Tersalin!';
        } catch (e) {
            label.textContent = 'Gagal menyalin';
        }
        setTimeout(() => label.textContent = 'Salin Tautan', 2000);
    });
</script>
@endpush
