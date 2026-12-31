@php $color = $article->category->color ?: '#7c3aed'; @endphp
<article class="card h-100 apple-card-hover overflow-hidden">
    <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none">
        @if ($article->coverUrl())
            <img src="{{ $article->coverUrl() }}" alt="{{ $article->title }}" class="card-img-top" style="height:170px;object-fit:cover" loading="lazy">
        @else
            <div class="d-flex align-items-center justify-content-center text-white" style="height:170px;background:linear-gradient(135deg,{{ $color }},#10101c)">
                <i class="ti {{ $article->category->icon ?: 'ti-news' }} fs-1"></i>
            </div>
        @endif
    </a>
    <div class="card-body d-flex flex-column">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
            <a href="{{ route('articles.category', $article->category->slug) }}" class="badge text-white text-decoration-none" style="background:{{ $color }}">
                {{ $article->category->name }}
            </a>
            <span class="small text-secondary">{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
        </div>
        <h3 class="card-title h4 mb-2">
            <a href="{{ route('articles.show', $article->slug) }}" class="text-dark text-decoration-none">{{ $article->title }}</a>
        </h3>
        <p class="text-secondary small flex-grow-1">{{ \Illuminate\Support\Str::limit($article->excerpt, 130) }}</p>
        <div class="d-flex justify-content-between align-items-center small text-secondary">
            <span><i class="ti ti-clock me-1"></i>{{ $article->readingMinutes() }} menit baca</span>
            <span><i class="ti ti-eye me-1"></i>{{ number_format($article->views, 0, ',', '.') }}</span>
        </div>
    </div>
</article>
