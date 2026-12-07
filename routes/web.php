<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\PenjualRegisterController;
use App\Http\Controllers\Pembeli\StanController;
use App\Http\Controllers\Pembeli\MenuController;
use App\Http\Controllers\Pembeli\CartController;
use App\Http\Controllers\Pembeli\CheckoutController;
use App\Http\Controllers\Pembeli\StatusPesananController;
use App\Http\Controllers\Pembeli\NotificationController as PembeliNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Penjual\StatusController;
use App\Http\Controllers\Penjual\DashboardController as PenjualDashboardController;
use App\Http\Controllers\Penjual\OrderController as PenjualOrderController;
use App\Http\Controllers\Penjual\LaporanController;
use App\Http\Middleware\HanyaAdmin;
use App\Http\Middleware\HanyaPenjual;
use App\Http\Middleware\PenjualDisetujui;
use App\Http\Controllers\Penjual\TenantController as PenjualTenantController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ValidasiController;
use App\Http\Controllers\Admin\StatusStanController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;

// Landing Page
Route::get('/', [LandingController::class, 'index'])->name('landing');

// Daftar stan dan menu (bisa dibuka tamu)
Route::get('/stan', [StanController::class, 'index'])->name('stan.index');
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// Keranjang
Route::get('/keranjang', [CartController::class, 'index'])->name('keranjang.index');
Route::get('/keranjang/detail', [CartController::class, 'detail'])->name('keranjang.detail');

// Authentication (hanya untuk yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.process');

    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.process');

    Route::get('/daftar-penjual', [PenjualRegisterController::class, 'showRegister'])->name('register.penjual');
    Route::post('/daftar-penjual', [PenjualRegisterController::class, 'register'])->name('register.penjual.process');
});

// Area setelah login
Route::middleware('auth')->group(function () {
Route::get('/status-pesanan/{id}', [StatusPesananController::class, 'show'])->name('status-pesanan.show');

    // Riwayat pembelian pembeli
    Route::get('/riwayat-pembelian', [\App\Http\Controllers\Pembeli\OrderController::class, 'riwayat'])
        ->name('pembeli.riwayat');

    Route::get('/pembeli/dashboard', fn () => redirect()->route('stan.index'))
        ->name('pembeli.dashboard');

    // Notifikasi pembeli (lonceng)
    Route::get('/pembeli/notifikasi', [PembeliNotificationController::class, 'index'])
        ->name('pembeli.notifikasi');
    Route::post('/pembeli/notifikasi/baca', [PembeliNotificationController::class, 'baca'])
        ->name('pembeli.notifikasi.baca');
    Route::delete('/pembeli/notifikasi/{id}', [PembeliNotificationController::class, 'hapus'])
        ->whereNumber('id')
        ->name('pembeli.notifikasi.hapus');
    Route::delete('/pembeli/notifikasi', [PembeliNotificationController::class, 'hapusSemua'])
        ->name('pembeli.notifikasi.hapus-semua');

    // Checkout & pembayaran
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/pembayaran/{id}', [CheckoutController::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{id}/simulasi', [CheckoutController::class, 'simulatePayment'])->name('pembayaran.simulasi');

    // Status pesanan pembeli
    Route::get('/status-pesanan', [StatusPesananController::class, 'index'])->name('status-pesanan.index');
    Route::get('/status-pesanan/{id}/status', [StatusPesananController::class, 'status'])->name('status-pesanan.status');
    Route::get('/status-pesanan/{id}', [StatusPesananController::class, 'show'])->name('status-pesanan.show');

    // Penjual: status verifikasi (boleh dibuka sebelum disetujui)
    Route::get('/penjual/status', [StatusController::class, 'show'])
        ->middleware(HanyaPenjual::class)
        ->name('penjual.status');

    // Penjual: hanya untuk stan yang sudah disetujui admin
    Route::middleware(PenjualDisetujui::class)->group(function () {
        Route::get('/penjual/dashboard', [PenjualDashboardController::class, 'index'])
            ->name('penjual.dashboard');

        Route::put('/penjual/profil/password', [PenjualTenantController::class, 'updatePassword'])
            ->name('penjual.profil.password');

        // {orderTenant} = id baris order_tenants (status per stan)
        Route::patch('/penjual/pesanan/{orderTenant}/status', [PenjualOrderController::class, 'updateStatus'])
            ->name('penjual.pesanan.status');

        // Penjual: Kelola Menu
        Route::get('/penjual/menu', [\App\Http\Controllers\Penjual\MenuController::class, 'index'])
            ->name('penjual.menu.index');

        Route::get('/penjual/menu/tambah', [\App\Http\Controllers\Penjual\MenuController::class, 'create'])
            ->name('penjual.menu.create');

        Route::post('/penjual/menu', [\App\Http\Controllers\Penjual\MenuController::class, 'store'])
            ->name('penjual.menu.store');

        Route::get('/penjual/menu/{id}/edit', [\App\Http\Controllers\Penjual\MenuController::class, 'edit'])
            ->name('penjual.menu.edit');

        Route::put('/penjual/menu/{id}', [\App\Http\Controllers\Penjual\MenuController::class, 'update'])
            ->name('penjual.menu.update');

        Route::patch('/penjual/menu/{id}/status', [\App\Http\Controllers\Penjual\MenuController::class, 'toggleStatus'])
            ->name('penjual.menu.toggle-status');

        Route::delete('/penjual/menu/{id}', [\App\Http\Controllers\Penjual\MenuController::class, 'destroy'])
            ->name('penjual.menu.destroy');

        Route::get('/penjual/notifikasi', [\App\Http\Controllers\Penjual\NotifikasiController::class, 'index'])
            ->name('penjual.notifikasi');

        // Penjual: Laporan Penjualan
        Route::get('/penjual/laporan', [LaporanController::class, 'index'])
            ->name('penjual.laporan.index');

        Route::get('/penjual/laporan/unduh', [LaporanController::class, 'download'])
            ->name('penjual.laporan.download');

        // Penjual: Profil Toko
        Route::get('/penjual/profil', [PenjualTenantController::class, 'edit'])
            ->name('penjual.profil.index');
        Route::put('/penjual/profil', [PenjualTenantController::class, 'update'])
            ->name('penjual.profil.update');
    });

    // Admin
    Route::middleware(HanyaAdmin::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/unduh', [AdminDashboardController::class, 'unduh'])->name('dashboard.unduh');
        Route::get('notifikasi', [\App\Http\Controllers\Admin\NotifikasiController::class, 'index'])->name('notifikasi');

        // Validasi akun mitra
        Route::get('/validasi', [ValidasiController::class, 'index'])->name('validasi');
        Route::post('/validasi/{tenant}/setujui', [ValidasiController::class, 'setujui'])->name('validasi.setujui');
        Route::post('/validasi/{tenant}/tolak', [ValidasiController::class, 'tolak'])->name('validasi.tolak');

        // Status Stan
        Route::get('/status-stan', [StatusStanController::class, 'index'])
            ->name('status-stan');

        Route::patch('/status-stan/{tenant}/toggle', [StatusStanController::class, 'toggleStatus'])
            ->name('status-stan.toggle');

        // Profil Super Admin
        Route::get('/profil', [AdminProfileController::class, 'index'])
            ->name('profil');

        Route::put('/profil/informasi', [AdminProfileController::class, 'updateInfo'])
            ->name('profil.informasi');

        Route::put('/profil/password', [AdminProfileController::class, 'updatePassword'])
            ->name('profil.password');
    });

    // Profil
    Route::get('/profil', [ProfileController::class, 'show'])->name('profil');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});