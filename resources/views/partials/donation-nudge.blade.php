{{-- Ajakan donasi kecil setelah hasil. Bukan popup, bisa ditutup. --}}
<div class="alert alert-success mb-4" id="donation-nudge" role="note">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div>CATCPNS gratis untuk semua. Donasi seikhlasnya bantu server dan soal baru tetap jalan.</div>
        <div class="d-flex gap-2">
            <a href="{{ route('donation') }}" class="btn btn-sm btn-success btn-pill">Donasi</a>
            <button type="button" class="btn btn-sm btn-outline-secondary btn-pill" id="donation-nudge-close" aria-label="Tutup ajakan donasi">Tutup</button>
        </div>
    </div>
</div>
<script>
(function () {
    var box = document.getElementById('donation-nudge');
    if (!box) return;
    try {
        if (sessionStorage.getItem('catcpns-donation-nudge-closed') === '1') { box.remove(); return; }
    } catch (e) {}
    document.getElementById('donation-nudge-close').addEventListener('click', function () {
        box.remove();
        try { sessionStorage.setItem('catcpns-donation-nudge-closed', '1'); } catch (e) {}
    });
})();
</script>
