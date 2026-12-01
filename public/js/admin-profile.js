document.addEventListener("DOMContentLoaded", function () {
    /* =========================================
       TOGGLE PASSWORD
    ========================================= */

    const toggleButtons = document.querySelectorAll("[data-toggle-password]");

    toggleButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            const inputId = button.dataset.togglePassword;
            const input = document.getElementById(inputId);

            if (!input) return;

            const isPassword = input.type === "password";

            input.type = isPassword ? "text" : "password";

            button.setAttribute(
                "aria-label",
                isPassword ? "Sembunyikan kata sandi" : "Tampilkan kata sandi",
            );
        });
    });

    /* =========================================
       POPUP EDIT INFORMASI AKUN
    ========================================= */

    const openButton = document.getElementById("openProfileModal");
    const modal = document.getElementById("profileModal");

    const closeOverlay = document.getElementById("closeProfileModal");
    const closeButton = document.getElementById("closeProfileModalButton");
    const cancelButton = document.getElementById("cancelProfileModal");

    if (!modal) return;

    // Membuka popup
    function openModal() {
        modal.classList.add("active");
        modal.setAttribute("aria-hidden", "false");

        document.body.style.overflow = "hidden";

        const firstInput = modal.querySelector('input[name="nama"]');

        if (firstInput) {
            firstInput.focus();
        }
    }

    // Menutup popup
    function closeModal() {
        modal.classList.remove("active");
        modal.setAttribute("aria-hidden", "true");

        document.body.style.overflow = "";
    }

    // Klik tombol pensil
    if (openButton) {
        openButton.addEventListener("click", openModal);
    }

    // Klik tombol X
    if (closeButton) {
        closeButton.addEventListener("click", closeModal);
    }

    // Klik tombol Batal
    if (cancelButton) {
        cancelButton.addEventListener("click", closeModal);
    }

    // Klik area luar popup
    if (closeOverlay) {
        closeOverlay.addEventListener("click", closeModal);
    }

    // Tutup popup menggunakan tombol Escape
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("active")) {
            closeModal();
        }
    });

    // Buka kembali popup jika validasi form gagal
    if (modal.dataset.hasErrors === "true") {
        openModal();
    }
});
