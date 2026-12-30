{{-- Slot AdSense: landing / dashboard / hasil. ID kosong = production tidak tampil apa-apa. --}}
@php
    $adClientId = \App\Support\AppSettings::adsenseClientId();
    $adSlot = \App\Support\AppSettings::adsenseSlot($placement ?? 'exam');
    $adEnabled = $adClientId && $adSlot;
@endphp
@if ($adEnabled)
    <div class="my-4 text-center">
        <div class="small text-secondary text-uppercase fw-semibold mb-1">Iklan</div>
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ $adClientId }}" crossorigin="anonymous"></script>
        <ins class="adsbygoogle" style="display:block" data-ad-client="{{ $adClientId }}"
             data-ad-slot="{{ $adSlot }}" data-ad-format="auto" data-full-width-responsive="true"></ins>
        <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
    </div>
@elseif (app()->environment('local'))
    <div class="my-4 text-center border rounded-3 py-4 px-3 text-secondary">
        <div class="small text-uppercase fw-semibold mb-1">Iklan</div>
        <strong>Ruang iklan {{ $placement ?? '' }}</strong>
        <span class="small d-block">Contoh tampilan lokal. Iklan asli muncul setelah AdSense aktif.</span>
    </div>
@endif
