(function () {
    "use strict";

    var uid =
        (document.querySelector('meta[name="user-id"]') || {}).content ||
        "guest";
    var KEY = "kantin_keranjang_" + uid;

    function loadCart() {
        try {
            var d = JSON.parse(localStorage.getItem(KEY));
            return Array.isArray(d) ? d : [];
        } catch (e) {
            return [];
        }
    }

    document.addEventListener("click", function (e) {
        var btn = e.target.closest("[data-pesan-lagi]");
        if (!btn) return;

        var baru = JSON.parse(btn.dataset.pesanLagi);
        var cart = loadCart();

        baru.forEach(function (b) {
            var ada = cart.find(function (c) {
                return Number(c.id) === Number(b.id);
            });
            if (ada) {
                ada.qty = Number(ada.qty) + Number(b.qty);
            } else {
                cart.push(b);
            }
        });

        try {
            localStorage.setItem(KEY, JSON.stringify(cart));
        } catch (err) {}

        window.dispatchEvent(new Event("cartUpdated"));
        window.location.href = btn.dataset.cartUrl;
    });
})();