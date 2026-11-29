document.addEventListener("DOMContentLoaded", function () {
    const modals = document.querySelectorAll(".pm-modal-backdrop");

    function closeAllModals() {
        modals.forEach(function (modal) {
            modal.classList.remove("pm-modal-active");
            modal.setAttribute("aria-hidden", "true");
        });

        document.body.classList.remove("pm-modal-open");
    }

    function openModal(modalId) {
        closeAllModals();

        const modal = document.getElementById(modalId);

        if (!modal) {
            console.error("Popup tidak ditemukan:", modalId);
            return;
        }

        modal.classList.add("pm-modal-active");
        modal.setAttribute("aria-hidden", "false");
        document.body.classList.add("pm-modal-open");
    }

    // Tombol untuk membuka popup Edit atau Hapus.
    document.addEventListener("click", function (event) {
        const openButton = event.target.closest("[data-open-modal]");

        if (openButton) {
            event.preventDefault();

            const modalId = openButton.getAttribute("data-open-modal");
            openModal(modalId);

            return;
        }

        // Tombol tutup popup.
        const closeButton = event.target.closest("[data-close-modal]");

        if (closeButton) {
            event.preventDefault();
            closeAllModals();
            return;
        }

        // Klik area gelap di luar popup.
        if (event.target.classList.contains("pm-modal-backdrop")) {
            closeAllModals();
        }
    });

    // Tutup popup menggunakan tombol Escape.
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") {
            closeAllModals();
        }
    });
});
