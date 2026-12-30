@php
    $logoPath = null;
    try {
        $candidate = \App\Models\Setting::getValue('site_logo');
        if ($candidate && \Illuminate\Support\Facades\Storage::disk('public')->exists($candidate)) {
            $logoPath = $candidate;
        }
    } catch (\Throwable) {
        $logoPath = null;
    }
    $sizeClass = $sizeClass ?? 'avatar avatar-sm';
    $logoPx = match ($sizeClass) {
        'avatar avatar-lg' => 56,
        'avatar' => 48,
        default => 42,
    };
@endphp

@if ($logoPath)
    <span class="d-inline-flex align-items-center justify-content-center rounded-3 overflow-hidden flex-shrink-0"
          style="width: {{ $logoPx }}px; height: {{ $logoPx }}px; background: #ffffff; border: 1px solid rgba(15, 23, 42, 0.1); padding: 3px;">
        <img src="{{ asset('storage/'.$logoPath) }}" alt="Logo CATCPNS"
             style="width: 100%; height: 100%; object-fit: contain; display: block;">
    </span>
@else
    <span class="{{ $sizeClass }} bg-primary text-white rounded flex-shrink-0">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8.5 12.5 2.5 2.5 4.5-5"/></svg>
    </span>
@endif
