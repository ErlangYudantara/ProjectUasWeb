(function () {
    "use strict";

    const INTERVAL = 5000; // Cek setiap 5 detik

    let statusTerakhir = null;
    let statusStanTerakhir = null;
    let sedangMemperbarui = false;
    let timerCountdown = null;

    function ambilElemenUtama() {
        return document.getElementById("statusMainCard");
    }

    // Menjalankan countdown jika pesanan sudah selesai
    function jalankanCountdown(root) {
        const timer = root.querySelector("#closingTimer");

        if (!timer) return;

        clearTimeout(timerCountdown);

        let sisa = Number(timer.dataset.sisaDetik || 0);

        function hitung() {
            if (sisa <= 0) {
                window.location.href = timer.dataset.urlKeluar;
                return;
            }

            const menit = Math.floor(sisa / 60);
            const detik = String(sisa % 60).padStart(2, "0");

            timer.textContent = menit + ":" + detik;

            sisa--;

            timerCountdown = setTimeout(hitung, 1000);
        }

        hitung();
    }

    // Mengambil tampilan status terbaru tanpa reload browser
    async function perbaruiTampilan() {
        if (sedangMemperbarui || document.hidden) return;

        sedangMemperbarui = true;

        try {
            const halaman = await fetch(window.location.href, {
                method: "GET",
                cache: "no-store",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                },
                credentials: "same-origin",
            });

            if (!halaman.ok) return;

            const html = await halaman.text();
            const dokumen = new DOMParser().parseFromString(html, "text/html");

            const tampilanBaru = dokumen.querySelector("#statusMainCard");
            const tampilanLama = ambilElemenUtama();

            if (!tampilanBaru || !tampilanLama) return;

            // Ganti kartu status saja, bukan seluruh halaman
            tampilanLama.replaceWith(tampilanBaru);

            jalankanCountdown(tampilanBaru);
        } catch (error) {
            console.error("Gagal memperbarui status pesanan:", error);
        } finally {
            sedangMemperbarui = false;
        }
    }

    // Memeriksa perubahan status dari server
    async function cekStatus() {
        const kartu = ambilElemenUtama();

        if (!kartu || document.hidden) return;

        const urlStatus = kartu.dataset.statusUrl;
        const urlKeluar = kartu.dataset.urlKeluar;

        try {
            const response = await fetch(urlStatus, {
                method: "GET",
                cache: "no-store",
                headers: {
                    Accept: "application/json",
                },
                credentials: "same-origin",
            });

            if (!response.ok) return;

            const data = await response.json();

            if (!data.tampil) {
                window.location.href = urlKeluar;
                return;
            }

            const statusStan = JSON.stringify(data.stan || {});

            // Simpan status pertama kali saat halaman dibuka
            if (statusTerakhir === null) {
                statusTerakhir = data.status;
                statusStanTerakhir = statusStan;
                return;
            }

            // Perbarui tampilan jika status utama atau status stan berubah
            if (
                data.status !== statusTerakhir ||
                statusStan !== statusStanTerakhir
            ) {
                await perbaruiTampilan();

                statusTerakhir = data.status;
                statusStanTerakhir = statusStan;
            }
        } catch (error) {
            console.error("Gagal memeriksa status pesanan:", error);
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        const kartu = ambilElemenUtama();

        if (!kartu) return;

        jalankanCountdown(kartu);

        // Cek pertama setelah halaman selesai dibuka
        cekStatus();

        // Cek status secara berkala
        setInterval(cekStatus, INTERVAL);
    });
})();
