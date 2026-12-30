<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Simulasi CPNS') — Latihan CAT SKD Mandiri</title>
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/tabler/icons/tabler-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/apple-theme.css') }}" />
    @stack('styles')
</head>
<body class="@yield('body_class', '')">
    @yield('content')
    <script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
