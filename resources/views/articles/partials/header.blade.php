<header class="navbar navbar-expand-md apple-navbar sticky-top">
    <div class="container-xl">
        <a href="{{ route('landing') }}" class="navbar-brand text-decoration-none d-flex align-items-center gap-2">
            @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-sm'])
            <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#artikel-nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="artikel-nav">
            <ul class="navbar-nav me-auto ms-md-4 gap-md-2">
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('landing') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link fw-medium active text-primary" href="{{ route('articles.index') }}">Artikel</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('landing') }}#paket">Paket Soal</a></li>
                <li class="nav-item"><a class="nav-link fw-medium" href="{{ route('donation') }}">Donasi</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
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
