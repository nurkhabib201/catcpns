<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Akses Diblokir — Security Shield</title>
    <link rel="stylesheet" href="{{ asset('vendor/tabler/css/tabler.min.css') }}" />
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container container-tight py-4">
        <div class="card border-danger shadow-sm">
            <div class="card-status-top bg-danger"></div>
            <div class="card-body text-center p-5">
                <h1 class="text-danger fw-bold mb-2">403 — Akses Diblokir</h1>
                <p class="text-secondary mb-3">
                    IP Anda (<code>{{ $ip }}</code>) terdeteksi melakukan aktivitas mencurigakan dan diblokir oleh <strong>Security Shield</strong>.
                </p>
                @if ($reason)
                    <div class="alert alert-danger small text-start mb-3">
                        <strong>Alasan:</strong> {{ $reason }}
                    </div>
                @endif
                @if ($expiresAt)
                    <div class="small text-secondary">Blokir otomatis berakhir pada: {{ $expiresAt->format('d M Y H:i') }}</div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
