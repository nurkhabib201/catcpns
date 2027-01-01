<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'CATCPNS') — Latihan CAT SKD Mandiri</title>
    @include('partials.favicon')
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/tabler/icons/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/apple-theme.css') }}?v={{ @filemtime(public_path('css/apple-theme.css')) ?: '1' }}" />
    <link rel="stylesheet" href="{{ asset('css/genz-theme.css') }}?v={{ @filemtime(public_path('css/genz-theme.css')) ?: '1' }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <meta name="description" content="@yield('meta_description', 'CATCPNS — latihan CAT SKD CPNS: TWK, TIU, TKP, timer, pembahasan, peringkat.')" />
    @stack('meta')
    <meta name="theme-color" content="#10101c" />
    @stack('styles')
</head>
<body class="@yield('body_class', '')">
    @yield('content')
    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
    @stack('scripts')
    <script src="{{ asset('js/password-eye.js') }}" defer></script>
</body>
</html>
