{{-- Cloudflare Turnstile: tampil bila site key diisi Admin di Pengaturan Integrasi --}}
@if (\App\Support\Turnstile::siteKey())
    <div class="cf-turnstile mb-3" data-sitekey="{{ \App\Support\Turnstile::siteKey() }}" data-theme="auto"></div>
    @once
        @push('scripts')
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        @endpush
    @endonce
@endif
