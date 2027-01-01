<header id="public-fixed-nav" class="navbar navbar-expand-lg apple-navbar gz-public-nav fixed-top" style="z-index: 1030;">
    <div class="container-xl">
        <a href="{{ route('landing') }}" class="navbar-brand text-decoration-none d-flex align-items-center gap-2">
            @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-sm'])
            <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
        </a>
        <button class="navbar-toggler gz-burger" type="button" data-bs-toggle="collapse" data-bs-target="#artikel-nav" aria-controls="artikel-nav" aria-expanded="false" aria-label="Buka menu artikel">
                <i class="ti ti-menu-2"></i>
            </button>
        <div class="collapse navbar-collapse" id="artikel-nav">
            <ul class="navbar-nav me-auto ms-lg-4 gap-lg-1 gz-nav-links">
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('landing') }}"><i class="ti ti-home d-lg-none me-2"></i>Beranda</a></li>
                    <li class="nav-item dropdown d-none d-lg-block">
                        <a class="nav-link fw-medium dropdown-toggle {{ request()->routeIs('materi.*') ? 'active text-primary' : '' }}" href="{{ route('materi.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">Materi</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('materi.twk') }}"><i class="ti ti-flag me-2"></i>Materi TWK</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.tiu') }}"><i class="ti ti-calculator me-2"></i>Materi TIU</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.tkp') }}"><i class="ti ti-user-heart me-2"></i>Materi TKP</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.kedinasan') }}"><i class="ti ti-school me-2"></i>Materi Kedinasan</a></li>
                            <li><a class="dropdown-item" href="{{ route('materi.lainnya') }}"><i class="ti ti-books me-2"></i>Lainnya</a></li>
                        </ul>
                    </li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.twk') }}"><i class="ti ti-flag me-2"></i>Materi TWK</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.tiu') }}"><i class="ti ti-calculator me-2"></i>Materi TIU</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.tkp') }}"><i class="ti ti-user-heart me-2"></i>Materi TKP</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.kedinasan') }}"><i class="ti ti-school me-2"></i>Materi Kedinasan</a></li>
                    <li class="nav-item d-lg-none"><a class="nav-link fw-medium gz-nav-sub" href="{{ route('materi.lainnya') }}"><i class="ti ti-books me-2"></i>Materi Lainnya</a></li>
                <li class="nav-item"><a class="nav-link fw-medium {{ request()->routeIs('articles.*') ? 'active text-primary' : '' }}" href="{{ route('articles.index') }}"><i class="ti ti-news d-lg-none me-2"></i>Artikel</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('landing') }}#paket"><i class="ti ti-target-arrow d-lg-none me-2"></i>Paket Soal</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('donation') }}"><i class="ti ti-heart d-lg-none me-2"></i>Donasi</a></li>
                <li class="nav-item dropdown d-none d-lg-block">
                    <a class="nav-link fw-medium dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Lainnya</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('landing') }}#alur">Alur Belajar</a></li>
                        <li><a class="dropdown-item" href="{{ route('landing') }}#jadwal">Jadwal Seleksi</a></li>
                        <li><a class="dropdown-item" href="{{ route('landing') }}#tanya-jawab">Tanya Jawab</a></li>
                        <li><a class="dropdown-item" href="{{ route('landing') }}#kontak">Kontak Kami</a></li>
                    </ul>
                </li>
                <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="{{ route('landing') }}#jadwal"><i class="ti ti-calendar-event me-2"></i>Jadwal Seleksi</a></li>
                <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="{{ route('landing') }}#tanya-jawab"><i class="ti ti-help-circle me-2"></i>Tanya Jawab</a></li>
                <li class="nav-item d-lg-none"><a class="nav-link fw-medium" href="{{ route('landing') }}#kontak"><i class="ti ti-mail me-2"></i>Kontak Kami</a></li>
            </ul>
            <div class="d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 mt-3 mt-lg-0 gz-nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-primary btn-pill px-3">
                        <i class="ti ti-dashboard me-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-pill px-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-pill px-3">Daftar Gratis</a>
                @endauth
            </div>
        </div>
    </div>
</header>
<div id="public-fixed-spacer" style="height: 68px;"></div>
<script>
    (function () {
        var nav = document.getElementById('public-fixed-nav');
        var spacer = document.getElementById('public-fixed-spacer');
        function sync() { if (nav && spacer) spacer.style.height = nav.offsetHeight + 'px'; }
        sync();
        window.addEventListener('resize', sync);
    })();
</script>
@include('partials.mobile-bottom-nav')
