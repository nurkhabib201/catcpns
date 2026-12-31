{{-- Ajakan donasi yang jelas & menarik setelah selesai ujian (banner + pop-up 1x per sesi, mudah ditutup klik X). --}}
<div class="card border-0 shadow-sm mb-4 overflow-hidden" id="donation-nudge" role="note"
     style="background: linear-gradient(135deg, #ecfdf5 0%, #eff6ff 100%); border-left: 5px solid #10b981 !important;">
    <div class="card-body p-3 p-md-4 position-relative">
        <button type="button" class="btn-close position-absolute top-0 end-0 m-3" id="donation-nudge-close" aria-label="Tutup ajakan donasi"></button>
        <div class="row align-items-center g-3 pe-4">
            <div class="col-lg-8">
                <div class="d-flex align-items-start gap-3">
                    <span class="avatar avatar-md bg-success text-white rounded-3 flex-shrink-0">
                        <i class="ti ti-heart-handshake fs-2"></i>
                    </span>
                    <div>
                        <div class="fw-bold fs-3 text-dark mb-1">Semua Gratis — Bantu CATCPNS Tetap Online!</div>
                        <div class="text-secondary">
                            Semua <strong>20.200+ soal &amp; pembahasan</strong> gratis untuk semua peserta. Jika merasa terbantu, yuk dukung server &amp; update soal lewat donasi seikhlasnya (mulai Rp1.000 via QRIS).
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('donation') }}" class="btn btn-success btn-lg btn-pill px-4 fw-bold shadow-sm">
                    <i class="ti ti-qrcode me-2"></i>Donasi Seikhlasnya
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Pop-up Modal Donasi (tampil 1x per sesi browser, bisa ditutup klik X) --}}
<div class="modal modal-blur fade" id="donation-popup-modal" tabindex="-1" aria-labelledby="donationPopupLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header border-0 text-white" style="background: linear-gradient(135deg, #059669, #2563eb);">
                <div class="d-flex align-items-center gap-2">
                    <i class="ti ti-heart-handshake fs-2"></i>
                    <h5 class="modal-title fw-bold mb-0" id="donationPopupLabel">Terima Kasih Sudah Berlatih!</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div class="mb-2">
                    <span class="badge bg-success-lt text-success px-3 py-2 rounded-pill fw-semibold">100% Gratis • 20.200+ Soal HOTS</span>
                </div>
                <h3 class="fw-bold mb-2">Merasa Terbantu dengan Simulasi Ini?</h3>
                <p class="text-secondary mb-4">
                    Platform ini dibuat gratis agar semua pejuang NIP bisa berlatih tanpa biaya langganan.
                    Bantu kami menjaga server tetap aktif &amp; soal terus bertambah dengan <strong>donasi seikhlasnya mulai Rp1.000</strong> via QRIS.
                </p>
                <div class="d-grid gap-2">
                    <a href="{{ route('donation') }}" class="btn btn-success btn-lg btn-pill fw-bold shadow-sm">
                        <i class="ti ti-qrcode me-2"></i>Donasi Sekarang (QRIS / Link)
                    </a>
                    <button type="button" class="btn btn-link text-secondary text-decoration-none" data-bs-dismiss="modal">
                        Nanti saja, lanjut lihat pembahasan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var box = document.getElementById('donation-nudge');
    var closeBtn = document.getElementById('donation-nudge-close');
    if (box && closeBtn) {
        try {
            if (sessionStorage.getItem('catcpns-donation-nudge-closed') === '1') {
                box.remove();
            }
        } catch (e) {}
        closeBtn.addEventListener('click', function () {
            box.remove();
            try { sessionStorage.setItem('catcpns-donation-nudge-closed', '1'); } catch (e) {}
        });
    }

    var modalEl = document.getElementById('donation-popup-modal');
    if (!modalEl) return;

    function showDonationPopup() {
        try {
            if (sessionStorage.getItem('catcpns-donation-popup-shown') === '1') return;
            sessionStorage.setItem('catcpns-donation-popup-shown', '1');
        } catch (e) {}

        var bs = window.bootstrap || (window.tabler && window.tabler.bootstrap);
        if (bs && bs.Modal) {
            new bs.Modal(modalEl).show();
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () { setTimeout(showDonationPopup, 900); });
    } else {
        setTimeout(showDonationPopup, 900);
    }
})();
</script>
