(function () {
    "use strict";

    var uidElement = document.querySelector('meta[name="user-id"]');
    var uid = uidElement ? uidElement.content : "guest";

    var FAVORITE_KEY = "kantin_favorit_" + uid;
    var CART_KEY = "kantin_keranjang_" + uid;

    var modal = document.getElementById("favoriteModal");
    var list = document.getElementById("favoriteList");
    var subtitle = document.getElementById("favoriteSubtitle");
    var countBadge = document.getElementById("favoriteMenuCount");
    var openButton = document.getElementById("openFavoriteModal");
    var closeButton = document.getElementById("closeFavoriteModal");
    var orderAllButton = document.getElementById("orderAllFavorites");

    function readStorage(key) {
        try {
            var value = JSON.parse(localStorage.getItem(key));
            return Array.isArray(value) ? value : [];
        } catch (error) {
            return [];
        }
    }

    function saveStorage(key, data) {
        try {
            localStorage.setItem(key, JSON.stringify(data));
        } catch (error) {
            console.error("Gagal menyimpan data:", error);
        }
    }

    function rupiah(value) {
        return "Rp " + Number(value || 0).toLocaleString("id-ID");
    }

    function getFavorites() {
        return readStorage(FAVORITE_KEY);
    }

    function updateFavoriteButtons() {
        var favorites = getFavorites();

        document
            .querySelectorAll("[data-favorite-button]")
            .forEach(function (button) {
                var id = Number(button.dataset.id);

                var active = favorites.some(function (item) {
                    return Number(item.id) === id;
                });

                button.classList.toggle("is-favorite", active);

                button.setAttribute("aria-pressed", active ? "true" : "false");

                button.setAttribute(
                    "aria-label",
                    active ? "Hapus dari favorit" : "Tambahkan ke favorit",
                );
            });
    }

    function updateFavoriteCount() {
        var total = getFavorites().length;

        if (countBadge) {
            countBadge.textContent = total;
        }

        if (subtitle) {
            subtitle.textContent = total + " Menu Disimpan";
        }
    }

    function updateCartBadge() {
        var cart = readStorage(CART_KEY);
        var total = cart.reduce(function (sum, item) {
            return sum + Number(item.qty || 0);
        }, 0);

        var badge = document.getElementById("headerCartCount");

        if (badge) {
            badge.textContent = total;
            badge.classList.toggle("has-items", total > 0);
        }
    }

    function renderFavorites() {
        var favorites = getFavorites();

        // Selalu perbarui jumlah dan ikon hati,
        // termasuk ketika sedang berada di halaman menu.
        updateFavoriteCount();
        updateFavoriteButtons();

        // Bagian popup hanya diproses jika elemennya tersedia.
        if (!list) return;

        if (!favorites.length) {
            list.innerHTML = `
            <div class="fav-empty">
                <span>♡</span>
                <strong>Belum ada menu favorit</strong>
                <p>Tekan ikon hati pada menu untuk menyimpannya di sini.</p>
            </div>
        `;
            return;
        }

        list.innerHTML = favorites
            .map(function (item) {
                var image = item.foto || "";

                return `
            <article class="fav-item">
                <img
                    src="${escapeAttribute(image)}"
                    alt="${escapeAttribute(item.nama)}"
                    onerror="this.style.visibility='hidden'"
                >

                <div class="fav-item-info">
                    <small>${escapeHtml(item.stan)}</small>
                    <strong>${escapeHtml(item.nama)}</strong>
                    <span>${rupiah(item.harga)}</span>
                </div>

                <div class="fav-item-actions">
                    <button
                        type="button"
                        class="fav-remove"
                        data-remove-favorite="${Number(item.id)}"
                        aria-label="Hapus dari favorit"
                    >♥</button>

                    <button
                        type="button"
                        class="fav-order"
                        data-order-favorite="${Number(item.id)}"
                    >+ Pesan</button>
                </div>
            </article>
        `;
            })
            .join("");
    }

    function escapeHtml(value) {
        return String(value || "").replace(/[&<>"']/g, function (char) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;",
            }[char];
        });
    }

    function escapeAttribute(value) {
        return escapeHtml(value);
    }

    function toggleFavorite(button) {
        var item = {
            id: Number(button.dataset.id),
            nama: button.dataset.nama || "",
            harga: Number(button.dataset.harga || 0),
            stanId: Number(button.dataset.stanId || 0),
            stan: button.dataset.stan || "",
            foto: button.dataset.foto || "",
        };

        var favorites = getFavorites();
        var index = favorites.findIndex(function (favorite) {
            return Number(favorite.id) === item.id;
        });

        if (index >= 0) {
            favorites.splice(index, 1);
        } else {
            favorites.push(item);
        }

        saveStorage(FAVORITE_KEY, favorites);
        renderFavorites();

        window.dispatchEvent(new CustomEvent("kantin:favorite-updated"));
    }

    function addToCart(item) {
        var cart = readStorage(CART_KEY);

        var found = cart.find(function (cartItem) {
            return Number(cartItem.id) === Number(item.id);
        });

        if (found) {
            found.qty = Number(found.qty || 0) + 1;
        } else {
            cart.push({
                id: Number(item.id),
                nama: item.nama,
                harga: Number(item.harga),
                stanId: Number(item.stanId),
                stan: item.stan,
                qty: 1,
            });
        }

        saveStorage(CART_KEY, cart);
        updateCartBadge();

        window.dispatchEvent(new CustomEvent("kantin:cart-updated"));

        return true;
    }

    function closeModal() {
        if (!modal) return;

        modal.classList.remove("show");
        modal.setAttribute("aria-hidden", "true");
        document.body.classList.remove("favorite-modal-open");
    }

    function openModal() {
        if (!modal) return;

        var dropdown = document.querySelector("details.um[open]");

        if (dropdown) {
            dropdown.removeAttribute("open");
        }

        renderFavorites();

        modal.classList.add("show");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("favorite-modal-open");
    }

    document.addEventListener("click", function (event) {
        var favoriteButton = event.target.closest("[data-favorite-button]");

        if (favoriteButton) {
            toggleFavorite(favoriteButton);
            return;
        }

        var removeButton = event.target.closest("[data-remove-favorite]");

        if (removeButton) {
            var removeId = Number(removeButton.dataset.removeFavorite);
            var favorites = getFavorites().filter(function (item) {
                return Number(item.id) !== removeId;
            });

            saveStorage(FAVORITE_KEY, favorites);
            renderFavorites();
            return;
        }

        var orderButton = event.target.closest("[data-order-favorite]");

        if (orderButton) {
            var orderId = Number(orderButton.dataset.orderFavorite);
            var item = getFavorites().find(function (favorite) {
                return Number(favorite.id) === orderId;
            });

            if (item) {
                addToCart(item);
                orderButton.textContent = "Ditambahkan";
                orderButton.disabled = true;

                setTimeout(function () {
                    orderButton.textContent = "+ Pesan";
                    orderButton.disabled = false;
                }, 800);
            }

            return;
        }
    });

    if (openButton) {
        openButton.addEventListener("click", openModal);
    }

    if (closeButton) {
        closeButton.addEventListener("click", closeModal);
    }

    if (modal) {
        modal.addEventListener("click", function (event) {
            if (event.target === modal) {
                closeModal();
            }
        });
    }

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeModal();
        }
    });

    if (orderAllButton) {
        orderAllButton.addEventListener("click", function () {
            var favorites = getFavorites();

            if (!favorites.length) return;

            favorites.forEach(function (item) {
                addToCart(item);
            });

            closeModal();
            window.location.href = "/keranjang";
        });
    }

    window.addEventListener("storage", function (event) {
        if (event.key === FAVORITE_KEY) {
            renderFavorites();
        }

        if (event.key === CART_KEY) {
            updateCartBadge();
        }
    });

    window.addEventListener("kantin:cart-updated", updateCartBadge);

    window.addEventListener("pageshow", function () {
        renderFavorites();
        updateCartBadge();
    });

    renderFavorites();
    updateCartBadge();
})();
