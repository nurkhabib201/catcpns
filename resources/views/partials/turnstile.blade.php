{{-- Cloudflare Turnstile dari Setting Admin.
     Site Key terisi = widget asli. Kosong di local/admin preview = placeholder jujur.
     Kosong di production = tidak tampil agar peserta tidak melihat kotak rusak. --}}
@php
    $turnstileSiteKey = \App\Support\Turnstile::siteKey();
    $showTurnstilePlaceholder = ! $turnstileSiteKey && (
        app()->environment(['local', 'testing'])
        || (auth()->check() && auth()->user()->isAdmin())
        || \App\Support\Turnstile::enabled()
    );
@endphp
@if ($turnstileSiteKey)
    <div class="cf-turnstile mb-3" data-sitekey="{{ $turnstileSiteKey }}" data-theme="auto"></div>
    @once
        @push('scripts')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endpush
    @endonce
@elseif ($showTurnstilePlaceholder)
    <div class="turnstile-placeholder mb-3" role="note" aria-label="Captcha Cloudflare belum aktif">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6l7-3z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
        <span>Captcha Cloudflare belum aktif — isi Site Key di Admin</span>
    </div>
@endif
