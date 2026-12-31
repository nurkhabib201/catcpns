<div class="card mb-3">
    <div class="card-body">
        <h3 class="h4 mb-3"><i class="ti ti-search me-1 text-primary"></i> Cari Artikel</h3>
        <form action="{{ route('articles.index') }}" method="GET" class="d-flex gap-2">
            <input type="search" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="Kata kunci...">
            <button class="btn btn-primary" type="submit" aria-label="Cari"><i class="ti ti-search"></i></button>
        </form>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h3 class="h4 mb-3">Kategori</h3>
        <div class="list-group list-group-flush">
            @foreach ($categories as $cat)
                <a href="{{ route('articles.category', $cat->slug) }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center px-0 {{ isset($category) && $category?->id === $cat->id ? 'fw-bold text-primary' : '' }}">
                    <span><span class="badge me-2" style="background:{{ $cat->color ?: '#7c3aed' }}">&nbsp;</span>{{ $cat->name }}</span>
                    <span class="badge bg-secondary-lt text-secondary">{{ $cat->published_count }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="card mb-3">
    <div class="card-body">
        <h3 class="h4 mb-3">Artikel Terbaru</h3>
        @forelse ($latest as $item)
            <a href="{{ route('articles.show', $item->slug) }}" class="d-flex gap-2 text-decoration-none mb-3">
                <span class="avatar rounded flex-shrink-0 text-white" style="background:{{ $item->category->color ?: '#7c3aed' }}">
                    <i class="ti {{ $item->category->icon ?: 'ti-news' }}"></i>
                </span>
                <span>
                    <span class="d-block fw-semibold text-dark small">{{ $item->title }}</span>
                    <span class="small text-secondary">{{ optional($item->published_at)->translatedFormat('d M Y') }}</span>
                </span>
            </a>
        @empty
            <p class="text-secondary small mb-0">Belum ada artikel terbit.</p>
        @endforelse
    </div>
</div>

<div class="card gz-dark border-0 mb-3">
    <div class="card-body text-center py-4">
        <i class="ti ti-target-arrow fs-1" style="color:#a3e635"></i>
        <h3 class="h3 text-white mt-2">Siap latihan SKD?</h3>
        <p class="small mb-3" style="color:rgba(255,255,255,.75)">Semua paket TWK, TIU, TKP gratis. Skor langsung keluar.</p>
        <a href="{{ route('register') }}" class="btn gz-cta btn-pill px-4">Latihan Gratis</a>
        <div class="mt-2">
            <a href="{{ route('donation') }}" class="small text-decoration-none" style="color:#2dd4bf">
                <i class="ti ti-heart me-1"></i> Dukung lewat donasi
            </a>
        </div>
    </div>
</div>

<div class="position-sticky" style="top:96px">
    @include('partials.adsense-slot', ['placement' => 'article'])
</div>
