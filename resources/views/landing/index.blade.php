<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kantin UPNVJ - Kantin Digital Praktis & Terjangkau</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="lp">

{{-- NAVBAR --}}
<header class="lp-nav">
    <a href="{{ route('landing') }}" class="lp-brand">
        <img src="{{ asset('images/logo-upnvj.png') }}" alt="Logo UPN Veteran Jakarta">
        <span><strong>Kantin UPNVJ</strong><small>GREEN CAMPUS FOOD HALL</small></span>
    </a>

    <div class="lp-actions">
        <a href="{{ auth()->check() ? route('keranjang.index') : route('login') }}" class="lp-icon" aria-label="Keranjang">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.7 13.4a2 2 0 0 0 2 1.6h9.7a2 2 0 0 0 2-1.6L23 6H6"/></svg>
        </a>
        <a href="{{ auth()->check() ? route('status-pesanan.index') : route('login') }}" class="lp-icon" aria-label="Notifikasi">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
        </a>

        @auth
            @php
                $tujuan = auth()->user()->role === 'admin' ? route('admin.dashboard')
                    : (auth()->user()->role === 'penjual' ? route('penjual.dashboard') : route('stan.index'));
            @endphp
            <a href="{{ $tujuan }}" class="lp-btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="lp-btn">Masuk</a>
        @endauth
    </div>
</header>

{{-- HERO --}}
<section class="lp-hero">
    <div class="lp-hero-text" data-reveal="left">
        <h1>Kantin Digital<br><span>Praktis &amp; Terjangkau</span></h1>
        <p>Nikmati beragam hidangan hangat dari kantin kampus UPNVJ dengan harga bersahabat. Proses mudah, cepat, dan tanpa antre.</p>

        <div class="lp-cta">
            <a href="{{ auth()->check() ? route('stan.index') : route('login') }}" class="lp-btn big">
                Mulai Pesan Menu
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m9 6 6 6-6 6"/></svg>
            </a>
            <a href="#menu" class="lp-btn big ghost">Lihat Favorit</a>
        </div>

        <div class="lp-stats">
            <div><strong>{{ $jumlahMenu }}+</strong><span>Menu Tersedia</span></div>
            <div><strong class="gold">{{ number_format(max($jumlahPengguna, 1200), 0, ',', '.') }}+</strong><span>Mahasiswa Puas</span></div>
            <div><strong>{{ $jamBuka }}</strong><span>Buka Setiap Hari</span></div>
        </div>
    </div>

    <div class="lp-hero-visual" data-reveal="right">
        <span class="lp-blob a"></span>
        <span class="lp-blob b"></span>
        <figure class="lp-photo">
            <img src="{{ asset('images/stan/kantin.jpg') }}" alt="Suasana kantin UPNVJ">
            <figcaption>
                <strong>Pesan Instan</strong>
                <small>Pesan menu kantin hanya dalam 5 menit</small>
            </figcaption>
        </figure>
    </div>
</section>

{{-- MENU TERBAIK --}}
<section class="lp-section" id="menu">
    <h2 data-reveal>Pilihan Menu <span>Terbaik</span></h2>
    <p class="lp-sub" data-reveal>Berbagai hidangan lezat dan segar siap menemani aktivitas kuliah Anda di kampus UPNVJ.</p>

    <div class="lp-menu-grid">
        @forelse ($menus as $m)
            <article class="lp-card" data-reveal style="--d: {{ $loop->index * 120 }}ms">
                <div class="lp-card-img">
                    <img src="{{ $m->foto_url }}" alt="{{ $m->nama_menu }}" loading="lazy">
                    <span class="lp-heart {{ $loop->first ? 'on' : '' }}">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="{{ $loop->first ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/></svg>
                    </span>
                </div>
                <h3>{{ $m->nama_menu }}</h3>
                <p class="lp-price">Rp {{ number_format($m->harga, 0, ',', '.') }} <small>/{{ $m->category && str_contains(strtolower($m->category->nama_kategori ?? ''), 'minum') ? 'gelas' : 'porsi' }}</small></p>
                <a href="{{ auth()->check() ? route('menu.index', ['stan' => $m->tenant_id]) : route('login') }}" class="lp-pesan">Pesan</a>
            </article>
        @empty
            <p class="lp-sub">Menu belum tersedia.</p>
        @endforelse
    </div>
</section>

{{-- ALUR PEMESANAN --}}
<section class="lp-section lp-alt">
    <h2 data-reveal>Alur <span>Pemesanan</span></h2>
    <p class="lp-sub" data-reveal>Tiga langkah mudah untuk memesan makanan dan minuman di kantin kampus UPNVJ.</p>

    <div class="lp-steps">
        <article class="lp-step" data-reveal style="--d: 0ms">
            <span class="lp-step-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7a3 3 0 0 0 6 0V2M6 2v20M19 2v20M19 2c-3 3-3 8 0 10"/></svg>
            </span>
            <h3>1. Pilih Menu Favorit</h3>
            <p>Telusuri menu makanan dan minuman, lalu masukkan ke keranjang atau simpan ke favorit.</p>
        </article>
        <article class="lp-step" data-reveal style="--d: 120ms">
            <span class="lp-step-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3M21 14v.01M14 21h.01M17.5 21H21v-3.5"/></svg>
            </span>
            <h3>2. Bayar via QRIS</h3>
            <p>Selesaikan pembayaran non-tunai secara instan dan pantau status pesanan setelah checkout.</p>
        </article>
        <article class="lp-step" data-reveal style="--d: 240ms">
            <span class="lp-step-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
            </span>
            <h3>3. Ambil di Kantin</h3>
            <p>Terima notifikasi saat pesanan selesai disiapkan dan ambil langsung tanpa antre.</p>
        </article>
    </div>
</section>

{{-- FOOTER --}}
<footer class="lp-footer" data-reveal>
    <div class="lp-foot-brand">
        <span class="lp-foot-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.5 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10Z"/><path d="M2 21c0-3 1.9-5.5 5-6.5"/></svg>
        </span>
        <span><strong>UPNVJ Green Cafeteria</strong><small>Pusat Kuliner Sehat &amp; Berkelanjutan Kampus Bela Negara</small></span>
    </div>
    <div class="lp-foot-links">
        <a href="#">Pusat Bantuan</a>
        <a href="#">Ketentuan Layanan</a>
        <span>&copy; {{ date('Y') }} UPN Veteran Jakarta</span>
    </div>
</footer>

<script>
(function () {
    var nav = document.querySelector('.lp-nav');
    function onScroll() { nav.classList.toggle('scrolled', window.scrollY > 10); }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    var els = document.querySelectorAll('[data-reveal]');
    if (!('IntersectionObserver' in window)) {
        els.forEach(function (e) { e.classList.add('in'); });
        return;
    }
    // Masuk layar = muncul; keluar layar = disiapkan lagi, jadi animasi
    // berulang saat scroll ke bawah maupun ke atas.
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            en.target.classList.toggle('in', en.isIntersecting);
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    els.forEach(function (e) { io.observe(e); });
})();
</script>

</body>
</html>