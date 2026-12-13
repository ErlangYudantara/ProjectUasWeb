# Kantin Digital UPN Veteran Jakarta

Project UAS Pemrograman Web: aplikasi pemesanan makanan dan minuman untuk kantin **UPN Veteran Jakarta**. Pembeli (mahasiswa dan dosen) dapat memesan dari berbagai stan, penjual mengelola antrean pesanan dan menu, dan Super Admin memvalidasi akun mitra.

## Tim

| Peran                | Nama                            |
| -------------------- | ------------------------------- |
| Project Manager      | Arvin Maulana                   |
| Developer | Erlang Yudantara                |
| Developer | Muchammad Andika Rasyid Danendra |

## Tech Stack

| Bagian    | Teknologi                                         |
| --------- | ------------------------------------------------- |
| Framework | Laravel 12 (PHP 8.2)                              |
| Database  | MySQL                                             |
| Front-end | Blade, CSS, JavaScript (tanpa framework tambahan) |
| Deploy    | GitHub Actions, FTP ke InfinityFree               |

## Peran Pengguna

| Peran            | Akses                                                                                                        |
| ---------------- | ------------------------------------------------------------------------------------------------------------ |
| Pembeli          | Melihat stan dan menu, keranjang, pembayaran, status pesanan, riwayat, profil                                |
| Penjual (tenant) | Daftar akun sendiri, menunggu validasi admin, lalu mengelola antrean pesanan, menu, laporan, dan profil toko |
| Super Admin      | Dashboard, validasi akun mitra, status stan, profil super admin                                              |

## Matriks Kontribusi Anggota

| Sprint   | Arvin Maulana                                                  | Erlang Yudantara                                                      | Muchammad Andika Rasyid Danendra                            |
| -------- | -------------------------------------------------------------- | --------------------------------------------------------------------- | ----------------------------------------------------------- |
| Sprint 1 | Perencanaan sistem, koordinasi, dan desain UI/UX.              | Landing Page, autentikasi, otorisasi, dan pencarian stan.             | Pengembangan autentikasi.                                   |
| Sprint 2 | Pengembangan riwayat pembelian dan penyempurnaan halaman.      | Katalog stan dan menu, profil pengguna, serta pembayaran.             | Status pesanan dan penyempurnaan halaman pembeli.           |
| Sprint 3 | Kolaborasi perancangan dashboard dan profil toko.              | Antrean pesanan, pengelolaan menu, dan finalisasi dashboard penjual.  | Pengelolaan menu, dashboard penjual, dan laporan penjualan. |
| Sprint 4 | Koordinasi pengembangan dan penyempurnaan keseluruhan halaman. | Dashboard validasi akun mitra dan penyempurnaan halaman administrasi. | Profil Super Admin.                                         |

## Fitur

### Umum

- Landing page
- Login, register pembeli, dan pendaftaran akun tenant
- Pengalihan halaman berdasarkan peran dan status verifikasi

### Pembeli

- Daftar stan dengan pencarian tanpa refresh (AJAX)
- Daftar menu per stan dengan filter kategori
- Keranjang pesanan
- Pembayaran dan status pesanan
- Profil pengguna (ganti kata sandi dan foto)

### Penjual

- Halaman "Menunggu Validasi" dengan pengecekan status otomatis
- Antrean pesanan (diperbarui otomatis)
- Kelola menu, laporan penjualan, profil toko

### Super Admin

- Dashboard penjualan per stan (mingguan atau bulanan, tooltip, unduh CSV)
- Validasi akun mitra (setujui atau tolak dengan alasan)
- Notifikasi pendaftaran mitra baru di ikon lonceng
- Status stan (aktifkan atau nonaktifkan) dan profil super admin

## Progres Sprint

- [x] **Sprint 1 (Minggu 1)**: PM menyelesaikan desain penuh. Developer mengerjakan landing, autentikasi, dan otorisasi.
 HEAD
- [x] **Sprint 2 (Minggu 2, Pengguna)**: Menu makanan, keranjang pesanan, pembayaran, status pesanan, profil pengguna (ganti kata sandi).
- [x] **Sprint 3 (Minggu 3, Dashboard Penjual)**: Antrean pesanan, laporan penjualan, kelola menu, profil toko.
- [x] **Sprint 4 (Minggu 4, Super Admin)**: Dashboard admin, validasi akun mitra, status stan, dan profil super admin.

Catatan: Akun toko tidak lagi dibuat oleh admin. Penjual mendaftar sendiri, kemudian akun divalidasi oleh Super Admin.

- [x] **Sprint 2 (Minggu 2, Pengguna)**: menu makanan, keranjang pesanan, pembayaran, status pesanan, profil pengguna (ganti kata sandi).
- [x] **Sprint 3 (Minggu 3, Dashboard Penjual)**: antrean pesanan, laporan penjualan, kelola menu, profil toko.
- [x] **Sprint 4 (Minggu 4, Super Admin)**: dashboard admin, validasi akun mitra, profil super admin.
  - Akun toko tidak lagi dibuat admin. Penjual mendaftar sendiri, lalu admin memvalidasi.
 a70000c (nyelesain readme)

## Struktur Folder Utama

```text
app/Http/Controllers/
├── Auth/        # login, register pembeli, register penjual
├── Pembeli/     # stan, menu, keranjang, pesanan
├── Penjual/     # antrean, menu, laporan, profil toko
└── Admin/       # dashboard, validasi, status stan
app/Http/Middleware/   # HanyaAdmin, HanyaPenjual, PenjualDisetujui
resources/views/       # Blade per area (layouts, pembeli, penjual, admin, auth)
public/css, public/js  # CSS dan JavaScript tiap halaman
database/seeders/      # data awal (admin, kategori, stan, menu)
```

## Menjalankan di Lokal

Prasyarat: PHP 8.2, Composer, MySQL (misalnya XAMPP).

```bash
git clone https://github.com/ErlangYudantara/ProjectUasWeb.git
cd ProjectUasWeb

composer install
cp .env.example .env
php artisan key:generate
```

Atur database di `.env`:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kantin_upnvj2
DB_USERNAME=root
DB_PASSWORD=

SESSION_DRIVER=file
CACHE_STORE=file
```

Buat database kosong, impor skema tabel, lalu isi data awal dan jalankan server:

```bash
php artisan db:seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

> Foto menu dan stan yang diunggah tersimpan di `storage/app/public` dan tidak ikut Git. Minta salinannya dari anggota tim bila foto tidak tampil.

## Akun Uji (hanya untuk pengembangan)

<<<<<<< HEAD
| Peran       | Email                                          | Kata sandi |
| ----------- | ---------------------------------------------- | ---------- |
| Super Admin | [admin@kantin.test](mailto\:admin@kantin.test) | admin12345 |
| Penjual     | [erlang@gmail.com](mailto\:erlang@gmail.com)   | erlang123  |
| Penjual     | [arvin@gmail.com](mailto\:arvin@gmail.com)     | arvin123   |
| Penjual     | [andika@gmail.com](mailto\:andika@gmail.com)   | andika123  |
| Pembeli     | [candra@gmail.com](mailto\:candra@gmail.com)   | candra123  |

=======
| Peran | Email | Kata sandi |
|---|---|---|
| Super Admin | admin@kantin.test | admin12345 |
| Penjual | erlang@gmail.com | erlang123 |
| Penjual | arvin@gmail.com | arvin123 |
| Penjual | andika@gmail.com | andika123 |
| Pembeli | candra@gmail.com | andika123 |
>>>>>>> a70000c (nyelesain readme)
## Deploy

Setiap push ke branch `main` menjalankan GitHub Actions yang mengunggah kode lewat FTP ke InfinityFree.

- Tidak ikut diunggah: `.env`, `vendor`, `storage`, dan `bootstrap/cache`.
- Perubahan struktur database dijalankan manual lewat phpMyAdmin server.
- `.env` server dibuat langsung di server dan berbeda dari `.env` lokal.

## Alur Kerja Git

1. Buat branch dari `main` untuk tiap fitur.
2. Commit dan push, lalu buat Pull Request ke `main`.
3. Setelah di-merge, website otomatis diperbarui.
