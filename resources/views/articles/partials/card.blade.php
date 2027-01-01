@php $color = $article->category->color ?: '#7c3aed'; @endphp
<article class="card gz-article-card h-100">
    <a href="{{ route('articles.show', $article->slug) }}" class="gz-article-media" aria-label="{{ $article->title }}">
        @if ($article->coverUrl())
            <img src="{{ $article->coverUrl() }}" alt="{{ $article->title }}" class="gz-article-thumb" loading="lazy">
        @else
            <span class="gz-article-placeholder" style="background:linear-gradient(135deg,{{ $color }},#10101c)">
                <i class="ti {{ $article->category->icon ?: 'ti-news' }}"></i>
            </span>
        @endif
    </a>
    <div class="gz-article-body">
        <div class="gz-article-meta-top">
            <a href="{{ route('articles.category', $article->category->slug) }}" class="gz-article-badge" style="background:{{ $color }}">
                {{ $article->category->name }}
            </a>
            <span class="gz-article-date">{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
        </div>
        <h3 class="gz-article-title">
            <a href="{{ route('articles.show', $article->slug) }}">{{ $article->title }}</a>
        </h3>
        <p class="gz-article-excerpt">{{ $article->excerpt }}</p>
        <div class="gz-article-meta-bottom">
            <span><i class="ti ti-user me-1"></i>{{ $article->author->name ?? 'Tim CATCPNS' }}</span>
            <span><i class="ti ti-clock me-1"></i>{{ $article->readingMinutes() }} menit baca</span>
        </div>
    </div>
</article>
