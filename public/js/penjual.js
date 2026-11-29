// Menyegarkan antrean otomatis setiap 15 detik (tanpa memuat ulang seluruh halaman)
(function () {
    function refresh() {
        var box = document.getElementById('antrean');
        if (!box || document.hidden) return;

        fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.text(); })
            .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var baru = doc.getElementById('antrean');
                if (baru) box.innerHTML = baru.innerHTML; // kalau sesi habis, halaman login tidak punya #antrean -> diabaikan
            })
            .catch(function () {});
    }
    setInterval(refresh, 15000);
})();