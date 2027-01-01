<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'CATCPNS') — Latihan CAT SKD</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/tabler/icons/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/apple-theme.css') }}?v={{ @filemtime(public_path('css/apple-theme.css')) ?: '1' }}" />
    <link rel="stylesheet" href="{{ asset('css/genz-theme.css') }}?v={{ @filemtime(public_path('css/genz-theme.css')) ?: '1' }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <meta name="description" content="CATCPNS — latihan CAT SKD CPNS: TWK, TIU, TKP, timer, pembahasan, peringkat." />
    <meta name="theme-color" content="#10101c" />
    @stack('styles')
</head>
<body>
    @php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();

        // Menentukan accordion mana yang terbuka default (single-open accordion)
        $openGroup = 'eval';
        if ($isAdmin) {
            if (request()->routeIs('admin.articles.*')) {
                $openGroup = 'artikel';
            } elseif (request()->routeIs('bank.*')) {
                $openGroup = 'bank';
            } elseif (request()->routeIs('admin.backups*') || request()->routeIs('admin.security*') || request()->routeIs('admin.integrations*') || request()->routeIs('profile.edit')) {
                $openGroup = 'system';
            } elseif (request()->routeIs('packages.*') || request()->routeIs('exam.*')) {
                $openGroup = 'preview';
            } else {
                $openGroup = 'admin';
            }
        } else {
            $openGroup = request()->routeIs('materi.*') ? 'materi' : (request()->routeIs('packages.*') || request()->routeIs('exam.show') || request()->routeIs('exam.result') ? 'soal' : 'eval');
        }
    @endphp

    <div class="page">
        {{-- Sidebar Vertical Single-Open Accordion --}}
        <aside id="app-sidebar" class="navbar navbar-vertical navbar-expand-lg apple-sidebar" data-bs-theme="light" aria-label="Menu aplikasi">
            <div class="container-fluid">
                <div class="d-flex align-items-center justify-content-between w-100">
                    <h1 class="navbar-brand navbar-brand-autodark py-2 mb-0">
                        <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                            @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-sm'])
                            <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
                        </a>
                    </h1>
                    <button type="button" id="sidebar-close-btn" class="gz-drawer-close d-lg-none" aria-label="Tutup menu">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="px-2 pb-2 w-100">
                    <span class="badge w-100 py-2 {{ $isAdmin ? 'bg-indigo-lt text-indigo' : 'bg-azure-lt text-azure' }}">
                        <i class="ti {{ $isAdmin ? 'ti-shield-check' : 'ti-user' }} me-1"></i>
                        {{ $isAdmin ? 'Role: Admin' : 'Role: Peserta' }}
                    </span>
                </div>

                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <div class="px-2 py-2 w-100" id="sidebar-accordion">
                        @if ($isAdmin)
                            {{-- Admin Accordion 1: Monitoring --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-admin-monitor"
                                        aria-expanded="{{ $openGroup === 'admin' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-layout-dashboard me-2"></i>Monitoring Admin</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-admin-monitor" class="collapse {{ $openGroup === 'admin' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('admin.dashboard') }}" class="sidebar-sublink {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                            <i class="ti ti-chart-pie"></i> Dashboard Admin
                                        </a>
                                        <a href="{{ route('admin.participants') }}" class="sidebar-sublink {{ request()->routeIs('admin.participants') ? 'active' : '' }}">
                                            <i class="ti ti-users"></i> Daftar Peserta
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Admin Accordion 2: Manajemen Bank Soal --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-admin-bank"
                                        aria-expanded="{{ $openGroup === 'bank' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-database-edit me-2"></i>Manajemen Soal</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-admin-bank" class="collapse {{ $openGroup === 'bank' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('bank.index', ['category' => 'TWK']) }}" class="sidebar-sublink {{ request()->routeIs('bank.*') && request('category', $package->category ?? '') === 'TWK' ? 'active' : '' }}">
                                            <i class="ti ti-book"></i> Bank Soal TWK
                                        </a>
                                        <a href="{{ route('bank.index', ['category' => 'TIU']) }}" class="sidebar-sublink {{ request()->routeIs('bank.*') && request('category', $package->category ?? '') === 'TIU' ? 'active' : '' }}">
                                            <i class="ti ti-math"></i> Bank Soal TIU
                                        </a>
                                        <a href="{{ route('bank.index', ['category' => 'TKP']) }}" class="sidebar-sublink {{ request()->routeIs('bank.*') && request('category', $package->category ?? '') === 'TKP' ? 'active' : '' }}">
                                            <i class="ti ti-heart-handshake"></i> Bank Soal TKP
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Admin Accordion: Artikel --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-admin-artikel"
                                        aria-expanded="{{ $openGroup === 'artikel' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-news me-2"></i>Artikel</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-admin-artikel" class="collapse {{ $openGroup === 'artikel' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('admin.articles.index') }}" class="sidebar-sublink {{ request()->routeIs('admin.articles.index') || request()->routeIs('admin.articles.edit') ? 'active' : '' }}">
                                            <i class="ti ti-article"></i> Semua Artikel
                                        </a>
                                        <a href="{{ route('admin.articles.create') }}" class="sidebar-sublink {{ request()->routeIs('admin.articles.create') ? 'active' : '' }}">
                                            <i class="ti ti-pencil-plus"></i> Tulis Artikel
                                        </a>
                                        <a href="{{ route('admin.articles.categories.index') }}" class="sidebar-sublink {{ request()->routeIs('admin.articles.categories.*') ? 'active' : '' }}">
                                            <i class="ti ti-category"></i> Kategori Artikel
                                        </a>
                                        <a href="{{ route('articles.index') }}" class="sidebar-sublink">
                                            <i class="ti ti-eye"></i> Lihat Halaman Artikel
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Admin Accordion 3: Pengaturan & Sistem --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-admin-system"
                                        aria-expanded="{{ $openGroup === 'system' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-settings me-2"></i>Pengaturan &amp; Sistem</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-admin-system" class="collapse {{ $openGroup === 'system' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('profile.edit') }}" class="sidebar-sublink {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                                            <i class="ti ti-id"></i> Pengaturan Profil
                                        </a>
                                        <a href="{{ route('admin.backups') }}" class="sidebar-sublink {{ request()->routeIs('admin.backups*') ? 'active' : '' }}">
                                            <i class="ti ti-database-export"></i> Backup &amp; Restore
                                        </a>
                                        <a href="{{ route('admin.integrations') }}" class="sidebar-sublink {{ request()->routeIs('admin.integrations*') ? 'active' : '' }}">
                                            <i class="ti ti-plug-connected"></i> Pengaturan Integrasi
                                        </a>
                                        <a href="{{ route('admin.donation') }}" class="sidebar-sublink {{ request()->routeIs('admin.donation*') ? 'active' : '' }}">
                                            <i class="ti ti-heart"></i> Pengaturan Donasi
                                        </a>
                                        <a href="{{ route('admin.security') }}" class="sidebar-sublink {{ request()->routeIs('admin.security*') ? 'active' : '' }}">
                                            <i class="ti ti-shield-lock"></i> Security Advisor
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Admin Accordion 4: Preview Latihan --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-admin-preview"
                                        aria-expanded="{{ $openGroup === 'preview' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-player-play me-2"></i>Mode Latihan</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-admin-preview" class="collapse {{ $openGroup === 'preview' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('packages.index', ['category' => 'TWK']) }}" class="sidebar-sublink {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                                            <i class="ti ti-books"></i> Preview Paket Soal
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- Client Accordion 1: Mengerjakan Soal --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-client-soal"
                                        aria-expanded="{{ $openGroup === 'soal' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-edit me-2"></i>Mengerjakan Soal</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-client-soal" class="collapse {{ $openGroup === 'soal' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('packages.index', ['category' => 'SKD']) }}" class="sidebar-sublink {{ request()->routeIs('packages.*') && request('category', 'SKD') === 'SKD' ? 'active' : '' }}">
                                            <i class="ti ti-list-check"></i> SKD Gabungan (110 Soal)
                                        </a>
                                        <a href="{{ route('packages.index', ['category' => 'TWK']) }}" class="sidebar-sublink {{ request()->routeIs('packages.*') && request('category') === 'TWK' ? 'active' : '' }}">
                                            <i class="ti ti-flag"></i> Paket TWK (100 Paket)
                                        </a>
                                        <a href="{{ route('packages.index', ['category' => 'TIU']) }}" class="sidebar-sublink {{ request()->routeIs('packages.*') && request('category') === 'TIU' ? 'active' : '' }}">
                                            <i class="ti ti-calculator"></i> Paket TIU (100 Paket)
                                        </a>
                                        <a href="{{ route('packages.index', ['category' => 'TKP']) }}" class="sidebar-sublink {{ request()->routeIs('packages.*') && request('category') === 'TKP' ? 'active' : '' }}">
                                            <i class="ti ti-user-heart"></i> Paket TKP (100 Paket)
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Client Accordion: Materi Belajar --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-client-materi"
                                        aria-expanded="{{ $openGroup === 'materi' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-books me-2"></i>Materi Belajar</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-client-materi" class="collapse {{ $openGroup === 'materi' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('materi.twk') }}" class="sidebar-sublink">
                                            <i class="ti ti-flag"></i> Materi TWK
                                        </a>
                                        <a href="{{ route('materi.tiu') }}" class="sidebar-sublink">
                                            <i class="ti ti-calculator"></i> Materi TIU
                                        </a>
                                        <a href="{{ route('materi.tkp') }}" class="sidebar-sublink">
                                            <i class="ti ti-user-heart"></i> Materi TKP
                                        </a>
                                        <a href="{{ route('materi.kedinasan') }}" class="sidebar-sublink">
                                            <i class="ti ti-school"></i> Materi Kedinasan
                                        </a>
                                        <a href="{{ route('materi.lainnya') }}" class="sidebar-sublink">
                                            <i class="ti ti-books"></i> Materi Lainnya
                                        </a>
                                    </div>
                                </div>
                            </div>

                            {{-- Client Accordion 2: Evaluasi & Progres --}}
                            <div class="mb-2">
                                <button class="sidebar-accordion-btn" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#acc-client-eval"
                                        aria-expanded="{{ $openGroup === 'eval' ? 'true' : 'false' }}">
                                    <span><i class="ti ti-chart-bar me-2"></i>Evaluasi &amp; Progres</span>
                                    <i class="ti ti-chevron-down chevron-icon"></i>
                                </button>
                                <div id="acc-client-eval" class="collapse {{ $openGroup === 'eval' ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                    <div class="sidebar-subnav">
                                        <a href="{{ route('dashboard') }}" class="sidebar-sublink {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                            <i class="ti ti-dashboard"></i> Dashboard Saya
                                        </a>
                                        <a href="{{ route('exam.history') }}" class="sidebar-sublink {{ request()->routeIs('exam.history') ? 'active' : '' }}">
                                            <i class="ti ti-history"></i> Riwayat Ujian
                                        </a>
                                        <a href="{{ route('exam.ranking') }}" class="sidebar-sublink {{ request()->routeIs('exam.ranking') ? 'active' : '' }}">
                                            <i class="ti ti-trophy"></i> Peringkat Peserta
                                        </a>
                                        <a href="{{ route('articles.index') }}" class="sidebar-sublink">
                                            <i class="ti ti-news"></i> Baca Artikel
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Shared Accordion: Akun --}}
                        <div class="mb-2">
                            <button class="sidebar-accordion-btn" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#acc-account"
                                    aria-expanded="{{ request()->routeIs('profile.edit') ? 'true' : 'false' }}">
                                <span><i class="ti ti-user-circle me-2"></i>Akun</span>
                                <i class="ti ti-chevron-down chevron-icon"></i>
                            </button>
                            <div id="acc-account" class="collapse {{ request()->routeIs('profile.edit') ? 'show' : '' }}" data-bs-parent="#sidebar-accordion">
                                <div class="sidebar-subnav">
                                    <a href="{{ route('profile.edit') }}" class="sidebar-sublink {{ request()->routeIs('profile.edit') ? 'active' : '' }}">
                                        <i class="ti ti-id"></i> Ubah Nama Peserta
                                    </a>
                                    <a href="{{ route('donation') }}" class="sidebar-sublink {{ request()->routeIs('donation') ? 'active' : '' }}">
                                        <i class="ti ti-heart"></i> Donasi
                                    </a>
                                    <a href="{{ route('landing') }}" class="sidebar-sublink">
                                        <i class="ti ti-home"></i> Halaman Depan
                                    </a>
                                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="sidebar-sublink w-100 border-0 bg-transparent text-danger">
                                            <i class="ti ti-logout"></i> Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
        <div id="sidebar-backdrop" class="gz-sidebar-backdrop" aria-hidden="true"></div>

        <div class="page-wrapper">
            {{-- Top Header dengan Tombol Hamburger (di dalam page-wrapper agar ikut mojok saat sidebar ditutup) --}}
            <header class="navbar navbar-expand-md d-print-none sticky-top apple-navbar">
                <div class="container-fluid px-3 px-lg-4">
                    <button type="button" id="sidebar-open-btn" class="gz-burger me-2 d-lg-none" aria-controls="app-sidebar" aria-expanded="false" aria-label="Buka menu aplikasi">
                        <i class="ti ti-menu-2"></i>
                    </button>
                    <button type="button" id="sidebar-toggle-btn" class="btn btn-icon btn-outline-secondary me-2 d-none d-lg-inline-flex" title="Buka/Tutup Sidebar" aria-label="Toggle Sidebar">
                        <i class="ti ti-menu-2"></i>
                    </button>
                    <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="text-decoration-none d-flex d-lg-none align-items-center gap-2">
                        @include('partials.brand-logo', ['sizeClass' => 'avatar avatar-sm'])
                        <span class="fw-bold text-dark">CAT<span class="text-primary">CPNS</span></span>
                    </a>

                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold text-dark d-none d-lg-inline">
                            {{ $isAdmin ? 'Panel Administrator' : 'Ruang Latihan Peserta' }}
                        </span>
                    </div>

                    <div class="navbar-nav flex-row ms-auto align-items-center gap-2">
                        @if (! $isAdmin)
                            <a href="{{ route('packages.index') }}" class="btn btn-primary btn-sm btn-pill d-none d-sm-inline-flex">
                                <i class="ti ti-edit me-1"></i> Mengerjakan Soal
                            </a>
                        @endif

                        <div class="nav-item dropdown">
                            <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown" aria-label="Open user menu">
                                @if ($user->avatar)
                                    <span class="avatar avatar-sm rounded-circle" style="background-image: url('{{ $user->avatar }}')"></span>
                                @else
                                    <span class="avatar avatar-sm bg-primary-lt text-primary fw-bold rounded-circle">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </span>
                                @endif
                                <div class="d-none d-xl-block ps-2">
                                    <div class="fw-medium">{{ $user->name }}</div>
                                    <div class="mt-1 small text-secondary">{{ $isAdmin ? 'Admin' : 'Peserta' }}</div>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <a href="{{ route('profile.edit') }}" class="dropdown-item">
                                    <i class="ti ti-id me-2"></i> Ubah Nama Peserta
                                </a>
                                <a href="{{ route('landing') }}" class="dropdown-item">
                                    <i class="ti ti-home me-2"></i> Halaman Depan
                                </a>
                                <div class="dropdown-divider"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ti ti-logout me-2"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            @if (session('success') || session('info') || session('error'))
                <div class="container-fluid px-3 px-lg-4 pt-3">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ti ti-check"></i>
                                <div>{{ session('success') }}</div>
                            </div>
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif
                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ti ti-info-circle"></i>
                                <div>{{ session('info') }}</div>
                            </div>
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            <div class="d-flex align-items-center gap-2">
                                <i class="ti ti-alert-circle"></i>
                                <div>{{ session('error') }}</div>
                            </div>
                            <a class="btn-close" data-bs-dismiss="alert" aria-label="close"></a>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')

            <footer class="footer footer-transparent d-print-none">
                <div class="container-fluid px-3 px-lg-4">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">&copy; {{ date('Y') }} PT. Mikayla Indo Teknologi. Hak Cipta Dilindungi.</li>
                                <li class="list-inline-item"><a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="link-secondary">Privacy Policy</a></li>
                                <li class="list-inline-item"><a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="link-secondary">Terms of Service</a></li>
                                <li class="list-inline-item"><a href="https://mikaylatech.web.id/testimonials#" target="_blank" rel="noopener" class="link-secondary">Refund Policy</a></li>
                                <li class="list-inline-item">@include('partials.visitor-footer')</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const openBtn = document.getElementById('sidebar-open-btn');
            const closeBtn = document.getElementById('sidebar-close-btn');
            const backdrop = document.getElementById('sidebar-backdrop');
            const sidebar = document.getElementById('app-sidebar');
            function setDrawer(open) {
                const isDrawerMode = sidebar && window.getComputedStyle(sidebar).position === 'fixed';
                document.body.classList.toggle('sidebar-open', open && isDrawerMode);
                if (openBtn) openBtn.setAttribute('aria-expanded', (open && isDrawerMode) ? 'true' : 'false');
                document.body.style.overflow = (open && isDrawerMode) ? 'hidden' : '';
            }
            if (openBtn) openBtn.addEventListener('click', function () { setDrawer(true); });
            if (closeBtn) closeBtn.addEventListener('click', function () { setDrawer(false); });
            if (backdrop) backdrop.addEventListener('click', function () { setDrawer(false); });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') setDrawer(false);
            });
            if (sidebar) {
                sidebar.querySelectorAll('a[href]').forEach(function (link) {
                    link.addEventListener('click', function () {
                        if (window.innerWidth < 992) setDrawer(false);
                    });
                });
            }
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) setDrawer(false);
            });

            const toggleBtn = document.getElementById('sidebar-toggle-btn');
            if (toggleBtn) {
                if (localStorage.getItem('simulasicpns_sidebar') === 'collapsed') {
                    document.body.classList.add('sidebar-collapsed');
                }
                toggleBtn.addEventListener('click', function () {
                    document.body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(
                        'simulasicpns_sidebar',
                        document.body.classList.contains('sidebar-collapsed') ? 'collapsed' : 'expanded'
                    );
                });
            }
        });
    </script>
    @stack('scripts')
    <script src="{{ asset('js/password-eye.js') }}" defer></script>
</body>
</html>
