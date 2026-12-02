<div id="adToasts" class="ad-toasts" aria-live="polite"></div>

<div id="adConfirm" class="ad-modal" hidden>
    <div class="ad-modal-box" role="dialog" aria-modal="true">
        <div class="ad-modal-icon" id="adConfirmIcon"></div>
        <h3 id="adConfirmTitle"></h3>
        <p id="adConfirmText"></p>
        <div class="ad-modal-actions">
            <button type="button" class="ad-m-btn ghost" id="adConfirmNo">Batal</button>
            <button type="button" class="ad-m-btn" id="adConfirmYes"></button>
        </div>
    </div>
</div>

<script>
(function () {
    var ICON = {
        ok:   '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/></svg>',
        bell: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>',
        warn: '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4M12 16h.01"/></svg>',
        x:    '<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m15 9-6 6M9 9l6 6"/></svg>'
    };

    /* ---------- Toast ---------- */
    function toast(teks, opsi) {
        opsi = opsi || {};
        var el = document.createElement('div');
        el.className = 'ad-toast ' + (opsi.tipe || 'success');
        el.innerHTML = '<span class="ad-toast-ic">' + (opsi.tipe === 'error' ? ICON.x : opsi.tipe === 'info' ? ICON.bell : ICON.ok) + '</span>' +
            '<span class="ad-toast-tx"></span><button type="button" class="ad-toast-x" aria-label="Tutup">&times;</button>';
        el.querySelector('.ad-toast-tx').textContent = teks;
        if (opsi.href) {
            el.style.cursor = 'pointer';
            el.querySelector('.ad-toast-tx').addEventListener('click', function () { location.href = opsi.href; });
        }
        function tutup() { el.classList.add('out'); setTimeout(function () { el.remove(); }, 250); }
        el.querySelector('.ad-toast-x').addEventListener('click', tutup);
        document.getElementById('adToasts').appendChild(el);
        setTimeout(tutup, opsi.durasi || 5000);
    }
    window.adToast = toast;

    @if (session('success')) toast(@json(session('success'))); @endif
    @if (session('error'))   toast(@json(session('error')), {tipe: 'error'}); @endif

    /* ---------- Popup konfirmasi ---------- */
    var modal = document.getElementById('adConfirm');
    var yes = document.getElementById('adConfirmYes');
    var aksi = null;

    function buka(d, lanjut) {
        var tipe = d.tipe || 'danger';
        document.getElementById('adConfirmIcon').className = 'ad-modal-icon ' + tipe;
        document.getElementById('adConfirmIcon').innerHTML = tipe === 'success' ? ICON.ok : tipe === 'warn' ? ICON.warn : ICON.x;
        document.getElementById('adConfirmTitle').textContent = d.judul || 'Yakin?';
        document.getElementById('adConfirmText').textContent = d.teks || '';
        yes.textContent = d.ok || 'Ya';
        yes.className = 'ad-m-btn ' + tipe;
        aksi = lanjut;
        modal.hidden = false;
    }
    function tutupModal() { modal.hidden = true; aksi = null; }
    window.adConfirm = buka;

    document.getElementById('adConfirmNo').addEventListener('click', tutupModal);
    modal.addEventListener('click', function (e) { if (e.target === modal) tutupModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !modal.hidden) tutupModal(); });
    yes.addEventListener('click', function () { var f = aksi; tutupModal(); if (f) f(); });

    // Form dengan data-confirm-judul otomatis memunculkan popup
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.dataset || !form.dataset.confirmJudul || form.dataset.sudah) return;
        e.preventDefault();
        buka({
            judul: form.dataset.confirmJudul,
            teks:  form.dataset.confirmTeks,
            ok:    form.dataset.confirmOk,
            tipe:  form.dataset.confirmTipe
        }, function () {
            form.dataset.sudah = '1';
            HTMLFormElement.prototype.submit.call(form);
        });
    }, true);
})();
</script>