(function () {
    "use strict";

    var uid =
        (document.querySelector('meta[name="user-id"]') || {}).content ||
        "guest";

    var CART_KEY = "kantin_keranjang_" + uid;
    var LAST_MENU_KEY = "kantin_menu_terakhir_" + uid;

    function loadCart() {
        try {
            var data = JSON.parse(localStorage.getItem(CART_KEY));
            return Array.isArray(data) ? data : [];
        } catch (e) {
            return [];
        }
    }

    function getTotalQty() {
        return loadCart().reduce(function (total, item) {
            return total + (Number(item.qty) || 0);
        }, 0);
    }

    function updateBadge() {
        var badge = document.getElementById("headerCartCount");
        if (!badge) return;

        var total = getTotalQty();

        badge.textContent = total;
        badge.style.display = total > 0 ? "flex" : "none";
        badge.setAttribute("aria-label", total + " pesanan di keranjang");
    }

    function saveLastMenuUrl() {
        var url = new URL(window.location.href);

        if (url.pathname.replace(/\/$/, "") !== "/menu") return;
        if (!url.searchParams.has("stan")) return;

        try {
            localStorage.setItem(LAST_MENU_KEY, url.pathname + url.search);
        } catch (e) {}
    }

    function updateBackLink() {
        var backLink = document.querySelector(".k-back");
        if (!backLink) return;

        var lastMenu = null;

        try {
            lastMenu = localStorage.getItem(LAST_MENU_KEY);
        } catch (e) {}

        if (lastMenu) {
            backLink.href = lastMenu;
            return;
        }

        var items = loadCart();

        if (items.length > 0 && items[0].stanId) {
            backLink.href = "/menu?stan=" + encodeURIComponent(items[0].stanId);
        }
    }

    function refresh() {
        saveLastMenuUrl();
        updateBadge();
        updateBackLink();
    }

    document.addEventListener("DOMContentLoaded", refresh);
    window.addEventListener("pageshow", refresh);

    // Sinkronisasi jika keranjang berubah di tab browser lain.
    window.addEventListener("storage", function (event) {
        if (event.key === CART_KEY) {
            updateBadge();
        }
    });

    // Sinkronisasi perubahan keranjang di tab yang sama.
    window.addEventListener("kantin:cart-updated", updateBadge);

    // Kompatibilitas dengan event lama.
    window.addEventListener("cartUpdated", updateBadge);
})();
