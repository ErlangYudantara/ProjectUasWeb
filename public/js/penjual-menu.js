(function () {
    var $ = function (id) { return document.getElementById(id); };
    var modalAdd = $('modalAdd'), modalEdit = $('modalEdit'), modalDelete = $('modalDelete');
    if (!modalAdd) return;

    function open(m) { m.classList.add('pm-modal-active'); m.setAttribute('aria-hidden', 'false'); document.body.classList.add('pm-modal-open'); }
    function close(m) {
        m.classList.remove('pm-modal-active'); m.setAttribute('aria-hidden', 'true');
        if (!document.querySelector('.pm-modal-active')) document.body.classList.remove('pm-modal-open');
    }
    function closeAll() { [modalAdd, modalEdit, modalDelete].forEach(close); }

    function openDelete(url, nama, from) {
        $('deleteForm').action = url;
        $('deleteName').textContent = '\u2018' + nama + '\u2019';
        if (from) close(from);
        open(modalDelete);
    }

    document.addEventListener('click', function (e) {
        // Tambah
        var add = e.target.closest('.js-add-menu');
        if (add) { e.preventDefault(); open(modalAdd); return; }

        // Edit
        var ed = e.target.closest('.js-edit-menu');
        if (ed) {
            e.preventDefault();
            var d = ed.dataset;
            $('editForm').action = d.updateUrl;
            $('editNama').value = d.nama || '';
            $('editKategori').value = d.kategori || '';
            $('editHarga').value = d.harga || '';
            $('editDeskripsi').value = d.deskripsi || '';
            $('editStok').value = d.stok || 0;
            $('editPhoto').src = d.foto || '';
            $('editDeleteBtn').dataset.deleteUrl = d.deleteUrl;
            $('editDeleteBtn').dataset.nama = d.nama;
            open(modalEdit);
            return;
        }

        // Hapus dari kartu
        var del = e.target.closest('.js-delete-menu');
        if (del) { openDelete(del.dataset.deleteUrl, del.dataset.nama); return; }

        // Hapus dari dalam modal edit
        if (e.target.closest('#editDeleteBtn')) {
            var b = $('editDeleteBtn');
            openDelete(b.dataset.deleteUrl, b.dataset.nama, modalEdit);
            return;
        }

        // Tutup
        if (e.target.closest('.js-close-modal')) { e.preventDefault(); closeAll(); return; }

        // Klik area gelap
        if (e.target.classList && e.target.classList.contains('pm-modal-backdrop')) closeAll();
    });

    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });

    // Pratinjau foto
    document.addEventListener('change', function (e) {
        var inp = e.target;
        if (inp.type !== 'file' || !inp.files[0]) return;
        var url = URL.createObjectURL(inp.files[0]);
        if (inp.dataset.previewImg) $(inp.dataset.previewImg).src = url;
        if (inp.dataset.preview) {
            var box = $(inp.dataset.preview);
            box.textContent = '';
            box.style.backgroundImage = 'url(' + url + ')';
        }
    });

    // Buka lagi modal bila validasi gagal
    if (window.PM_HAS_ERRORS && window.PM_REOPEN && window.PM_REOPEN.modal) {
        if (window.PM_REOPEN.modal === 'add') open(modalAdd);
        if (window.PM_REOPEN.modal === 'edit' && window.PM_REOPEN.id) {
            $('editForm').action = window.PM_UPDATE_URL.replace('__ID__', window.PM_REOPEN.id);
            open(modalEdit);
        }
    }
    // Notifikasi: tutup otomatis setelah 3 detik atau saat × diklik
document.querySelectorAll('.pm-toast').forEach(function (t) {
    function tutup() {
        t.classList.add('hide');
        setTimeout(function () { t.remove(); }, 300);
    }
    var x = t.querySelector('.pm-toast-close');
    if (x) x.addEventListener('click', tutup);
    setTimeout(tutup, 3000);
});
})();