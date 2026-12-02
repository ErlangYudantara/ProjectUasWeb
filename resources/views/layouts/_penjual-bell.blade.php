<script>
(function () {
    var bell  = document.getElementById('pjBell');
    if (!bell) return;
    var dot   = document.getElementById('pjDot');

    var URL_NOTIF = @json(route('penjual.notifikasi'));
    var URL_ANTREAN = @json(route('penjual.dashboard'));
    var KEY = 'pj_notif_dilihat';

    var panel = document.createElement('div');
    panel.className = 'pj-notif-panel';
    panel.hidden = true;
    bell.parentNode.appendChild(panel);

    function dilihat() { try { return JSON.parse(sessionStorage.getItem(KEY) || 'null'); } catch (e) { return null; } }
    function simpan(a) { try { sessionStorage.setItem(KEY, JSON.stringify(a)); } catch (e) {} }

    function gambar(data) {
        if (dot) dot.hidden = data.jumlah === 0;
        bell.title = data.jumlah > 0 ? data.jumlah + ' pesanan baru menunggu konfirmasi' : 'Tidak ada pesanan baru';

        if (!data.daftar.length) {
            panel.innerHTML = '<div class="pj-notif-head">Notifikasi</div><div class="pj-notif-empty">Belum ada pesanan baru.</div>';
            return;
        }
        panel.innerHTML = '<div class="pj-notif-head">Pesanan Baru</div>' + data.daftar.map(function () {
            return '<a class="pj-notif-item" href="' + URL_ANTREAN + '"><b></b><span></span><small></small></a>';
        }).join('');
        panel.querySelectorAll('.pj-notif-item').forEach(function (el, i) {
            var n = data.daftar[i];
            el.querySelector('b').textContent = '#' + n.nomor;
            el.querySelector('span').textContent = 'Pesanan dari ' + n.pembeli;
            el.querySelector('small').textContent = n.waktu || '';
        });
        if (data.jumlah > data.daftar.length) {
            panel.insertAdjacentHTML('beforeend', '<a class="pj-notif-more" href="' + URL_ANTREAN + '">Lihat semua (' + data.jumlah + ')</a>');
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
                if (lama !== null && window.adToast) {
                    var baru = ids.filter(function (id) { return lama.indexOf(id) === -1; });
                    if (baru.length) {
                        var n = data.daftar.filter(function (x) { return x.id === baru[0]; })[0];
                        adToast(baru.length > 1 ? baru.length + ' pesanan baru masuk' : 'Pesanan baru #' + n.nomor + ' dari ' + n.pembeli,
                                { tipe: 'info', durasi: 6000, href: URL_ANTREAN });
                    }
                }
                simpan(ids);
            })
            .catch(function () {});
    }

    bell.addEventListener('click', function (e) { e.stopPropagation(); panel.hidden = !panel.hidden; });
    document.addEventListener('click', function (e) { if (!panel.contains(e.target)) panel.hidden = true; });

    cek();
    setInterval(function () { if (!document.hidden) cek(); }, 10000);
})();
</script>