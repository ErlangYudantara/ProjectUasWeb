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

    /* ---------- Notifikasi mitra baru (ikon lonceng) ---------- */
    var bell = document.getElementById('adBell');
    if (!bell) return;

    var URL_NOTIF = @json(route('admin.notifikasi'));
    var URL_VALIDASI = @json(route('admin.validasi'));
    var KEY = 'ad_notif_dilihat';

    var badge = document.createElement('span');
    badge.className = 'ad-bell-badge';
    badge.hidden = true;
    bell.appendChild(badge);

    var panel = document.createElement('div');
    panel.className = 'ad-notif-panel';
    panel.hidden = true;
    bell.parentNode.style.position = 'relative';
    bell.parentNode.appendChild(panel);

    function dilihat() { try { return JSON.parse(sessionStorage.getItem(KEY) || 'null'); } catch (e) { return null; } }
    function simpan(a) { try { sessionStorage.setItem(KEY, JSON.stringify(a)); } catch (e) {} }

    function gambar(data) {
        
       bell.classList.toggle('ada-notif', data.jumlah > 0);
       bell.title = data.jumlah > 0 ? data.jumlah + ' pengajuan mitra menunggu' : 'Tidak ada notifikasi baru';
        if (!data.daftar.length) {
            panel.innerHTML = '<div class="ad-notif-head">Notifikasi</div><div class="ad-notif-empty">Belum ada pengajuan baru.</div>';
            return;
        }
        panel.innerHTML = '<div class="ad-notif-head">Notifikasi</div>' + data.daftar.map(function (n) {
            return '<a class="ad-notif-item" href="' + URL_VALIDASI + '"><b></b><span>Mengajukan pendaftaran mitra</span><small>' + (n.waktu || '') + '</small></a>';
        }).join('');
        panel.querySelectorAll('.ad-notif-item b').forEach(function (b, i) { b.textContent = data.daftar[i].nama; });
        if (data.jumlah > data.daftar.length) {
            panel.insertAdjacentHTML('beforeend', '<a class="ad-notif-more" href="' + URL_VALIDASI + '">Lihat semua (' + data.jumlah + ')</a>');
        }
    }

    function cek() {
        fetch(URL_NOTIF, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (data) {
                if (!data) return;
                gambar(data);
                var ids = data.daftar.map(function (n) { return n.id; });
                var lama = dilihat();
                if (lama !== null) {
                    var baru = ids.filter(function (id) { return lama.indexOf(id) === -1; });
                    if (baru.length) {
                        var n = data.daftar.filter(function (x) { return x.id === baru[0]; })[0];
                        toast(baru.length > 1 ? baru.length + ' mitra baru mengajukan pendaftaran' : n.nama + ' mengajukan pendaftaran mitra',
                              { tipe: 'info', durasi: 5000, href: URL_VALIDASI });
                    }
                }
                simpan(ids);
            })
            .catch(function () {});
    }

    bell.addEventListener('click', function (e) {
        e.stopPropagation();
        panel.hidden = !panel.hidden;
    });
    document.addEventListener('click', function (e) {
        if (!panel.contains(e.target)) panel.hidden = true;
    });

    cek();
    setInterval(function () { if (!document.hidden) cek(); }, 10000);
})();
</script>