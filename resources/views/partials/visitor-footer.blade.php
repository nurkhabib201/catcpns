@php
    $visitorCounts = \App\Support\VisitorStats::counts();
@endphp
<div class="visitor-footer d-flex flex-wrap justify-content-center gap-2 gap-md-3 small" aria-label="Statistik pengunjung">
    <span class="badge rounded-pill px-3 py-2" style="background:rgba(45,212,191,.14);color:inherit;border:1px solid rgba(45,212,191,.35)">
        Pengunjung Hari ini <strong class="tabular-nums">{{ number_format($visitorCounts['today'], 0, ',', '.') }}</strong>
    </span>
    <span class="badge rounded-pill px-3 py-2" style="background:rgba(167,139,250,.14);color:inherit;border:1px solid rgba(167,139,250,.35)">
        Bulan ini <strong class="tabular-nums">{{ number_format($visitorCounts['month'], 0, ',', '.') }}</strong>
    </span>
    <span class="badge rounded-pill px-3 py-2" style="background:rgba(163,230,53,.14);color:inherit;border:1px solid rgba(163,230,53,.35)">
        Tahun ini <strong class="tabular-nums">{{ number_format($visitorCounts['year'], 0, ',', '.') }}</strong>
    </span>
</div>
