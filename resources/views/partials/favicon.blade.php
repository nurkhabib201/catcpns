@php
    $faviconUrl = null;
    $faviconMime = 'image/png';
    try {
        $candidate = \App\Models\Setting::getValue('site_logo');
        if ($candidate && \Illuminate\Support\Facades\Storage::disk('public')->exists($candidate)) {
            $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
            $faviconMime = match ($ext) {
                'webp' => 'image/webp',
                'jpg', 'jpeg' => 'image/jpeg',
                'svg' => 'image/svg+xml',
                default => 'image/png',
            };
            $ver = @filemtime(storage_path('app/public/'.$candidate)) ?: substr(md5($candidate), 0, 8);
            $faviconUrl = asset('storage/'.$candidate).'?v='.$ver;
        }
    } catch (\Throwable) {
        $faviconUrl = null;
    }

    if (! $faviconUrl) {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#4f46e5"/><stop offset="100%" stop-color="#db2777"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="url(#g)"/><circle cx="32" cy="32" r="18" fill="none" stroke="#fff" stroke-width="4.5"/><path d="M23.5 33l5.5 5.5 11.5-12" fill="none" stroke="#fff" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
        $faviconUrl = 'data:image/svg+xml,'.rawurlencode($svg);
        $faviconMime = 'image/svg+xml';
    }
@endphp
<link rel="icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}" />
<link rel="shortcut icon" type="{{ $faviconMime }}" href="{{ $faviconUrl }}" />
<link rel="apple-touch-icon" href="{{ $faviconUrl }}" />
