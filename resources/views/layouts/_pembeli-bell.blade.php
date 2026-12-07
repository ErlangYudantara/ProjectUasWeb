<script>
(function () {
    const bell = document.getElementById('byBell'), dot = document.getElementById('byDot');
    if (!bell) return;
    const wrap = bell.parentElement;
    const panel = document.createElement('div');
    panel.className = 'pj-notif-panel';
    panel.hidden = true;
    wrap.appendChild(panel);

    const URL_LIST  = @json(route('pembeli.notifikasi'));
    const URL_BACA  = @json(route('pembeli.notifikasi.baca'));
    const URL_HAPUS = @json(url('/pembeli/notifikasi'));   // DELETE /pembeli/notifikasi[/{id}]
    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const KEY = 'by_notif_seen_{{ auth()->id() }}';

    const seen = () => { try { return JSON.parse(localStorage.getItem(KEY) || '[]'); } catch (e) { return []; } };
    const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
    let belum = 0;

    const hdr = {'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json'};

    function gambar(d) {
        const kepala = '<div class="pj-notif-head"><span>Notifikasi</span>'
            + (d.items.length ? '<button type="button" class="pj-notif-clear" data-hapus-semua>Hapus semua</button>' : '')
            + '</div>';
        const isi = d.items.length
            ? d.items.map(i => `<div class="pj-notif-row" data-id="${i.id}">
                    <a class="pj-notif-item" href="${esc(i.url)}" style="${i.dibaca ? 'opacity:.6' : ''}">
                        <b>${esc(i.judul)}</b><span>${esc(i.teks)}</span><small>${esc(i.waktu)}</small>
                    </a>
                    <button type="button" class="pj-notif-x" data-hapus="${i.id}" aria-label="Hapus notifikasi" title="Hapus">&times;</button>
                </div>`).join('')
            : '<div class="pj-notif-empty">Belum ada notifikasi</div>';
        panel.innerHTML = kepala + isi;
    }

    async function cek() {
        try {
            const r = await fetch(URL_LIST, {headers: {'Accept': 'application/json'}});
            if (!r.ok) return;
            const d = await r.json();
            belum = d.belum_dibaca;
            dot.hidden = belum === 0;
            gambar(d);

            const s = seen();
            const baru = d.items.filter(i => !i.dibaca && !s.includes(i.id));
            if (baru.length) {
                if (typeof adToast === 'function') baru.slice(0, 3).forEach(i => adToast(i.teks));
                try { localStorage.setItem(KEY, JSON.stringify(s.concat(baru.map(i => i.id)).slice(-100))); } catch (e) {}
            }
        } catch (e) {}
    }

    panel.addEventListener('click', async e => {
        const satu = e.target.closest('[data-hapus]');
        const semua = e.target.closest('[data-hapus-semua]');
        if (!satu && !semua) return;
        e.preventDefault(); e.stopPropagation();

        try {
            const r = await fetch(satu ? URL_HAPUS + '/' + satu.dataset.hapus : URL_HAPUS,
                                  {method: 'DELETE', headers: hdr});
            if (!r.ok) return;
            if (typeof adToast === 'function') adToast(satu ? 'Notifikasi dihapus.' : 'Semua notifikasi dihapus.');
            await cek();
        } catch (err) {}
    });

    bell.addEventListener('click', e => {
        e.stopPropagation();
        panel.hidden = !panel.hidden;
        if (!panel.hidden && belum > 0) {
            dot.hidden = true; belum = 0;
            fetch(URL_BACA, {method: 'POST', headers: hdr});
        }
    });
    document.addEventListener('click', e => { if (!wrap.contains(e.target)) panel.hidden = true; });

    cek();
    setInterval(cek, 10000);
})();
</script>