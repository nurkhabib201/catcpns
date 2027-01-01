{{-- Navigasi bawah khusus HP untuk halaman publik --}}
<nav class="gz-bottom-nav d-lg-none" aria-label="Navigasi bawah">
    <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">
        <i class="ti ti-home"></i><span>Beranda</span>
    </a>
    <a href="{{ auth()->check() ? route('packages.index') : route('landing').'#paket' }}">
        <i class="ti ti-target-arrow"></i><span>Paket</span>
    </a>
    <a href="{{ route('materi.index') }}" class="{{ request()->routeIs('materi.*') ? 'active' : '' }}">
        <i class="ti ti-books"></i><span>Materi</span>
    </a>
    <a href="{{ route('articles.index') }}" class="{{ request()->routeIs('articles.*') ? 'active' : '' }}">
        <i class="ti ti-news"></i><span>Artikel</span>
    </a>
    @auth
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="ti ti-dashboard"></i><span>Dashboard</span>
        </a>
    @else
        <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">
            <i class="ti ti-login"></i><span>Masuk</span>
        </a>
    @endauth
</nav>
